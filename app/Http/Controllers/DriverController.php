<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Driver;
use App\Models\Account;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class DriverController extends Controller
{
     public function createDriver()
    {
        return view('drivers.create-driver');
    }
public function storeDriver(Request $request)
{
    $authUser = auth()->user();

    $validated = $request->validate([
        'name'           => 'required|string|max:255',
        'phone_number'   => 'required|string|max:15',
        'gender'         => 'nullable|in:Male,Female',
        'passport'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'id_document'    => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        'nin'            => 'required|string|unique:drivers',
        'license_number' => 'required|string|unique:drivers',
        'state'          => 'required|string|max:255',
        'lga'            => 'required|string|max:255',
        'park'           => 'required|string|max:255',
        'chapter'        => 'required|string|max:255',
        'car_make'       => 'nullable|string|max:255',
        'car_type'       => 'nullable|string|max:255',
        'car_year'       => 'nullable|string|max:4',
        'car_brand'      => 'nullable|string|max:255',
    ]);

    $role = 'driver';

    // Handle files
    if ($request->hasFile('passport')) {
        $passportName = $validated['nin'] . '_passport.' . $request->file('passport')->getClientOriginalExtension();
        $validated['passport'] = $request->file('passport')->storeAs('passports', $passportName, 'public');
    }

    if ($request->hasFile('id_document')) {
        $idName = $validated['nin'] . '_id.' . $request->file('id_document')->getClientOriginalExtension();
        $validated['id_document'] = $request->file('id_document')->storeAs('id_documents', $idName, 'public');
    }

    // Create user (drivers won’t log in → dummy password, no email)
    $user = User::create([
        'name'        => $validated['name'],
        'email'       => null,
        'username'    => null, // drivers won’t log in
        'phone_number'=> $validated['phone_number'],
        'gender'      => $validated['gender'] ?? null,
        'role'        => $role,
        'passport'    => $validated['passport'] ?? null,
        'id_document' => $validated['id_document'] ?? null,
        'password'    => bcrypt('driver123'), // dummy password
    ]);

    // Generate 6-digit unique driver ID
    $uniqueDriverId = 'DRV-' . str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);

    // Create driver
    $driver = Driver::create([
        'user_id'        => $user->id,
        'nin'            => $validated['nin'],
        'license_number' => $validated['license_number'],
        'state'          => $validated['state'],
        'lga'            => $validated['lga'],
        'park'           => $validated['park'],
        'chapter'        => $validated['chapter'],
        'car_make'       => $validated['car_make'] ?? null,
        'car_type'       => $validated['car_type'] ?? null,
        'car_year'       => $validated['car_year'] ?? null,
        'car_brand'      => $validated['car_brand'] ?? null,
        'agent_id'       => $authUser->role === 'agent' ? $authUser->id : null,
        'unique_driver_id' => $uniqueDriverId,
    ]);

    // Generate account
    Account::create([
        'driver_id'      => $driver->id,
        'account_number' => rand(1000000000, 9999999999), // fake 10-digit
        'bank_name'      => 'Zenith Bank',
    ]);

    return redirect()->route('drivers.create-driver')
        ->with('success', "Driver registered successfully. Driver ID: $uniqueDriverId");
}

 // Admin: see all drivers
    public function manageDrivers()
    {
        // Load drivers with their agent (user who registered them)
        $drivers = Driver::with('agent')->latest()->paginate(15);

        return view('drivers.manage-drivers', compact('drivers'));
    }

    // Agent: see only drivers under them
    public function myDrivers()
    {
        $userId = Auth::id();

        $drivers = Driver::where('agent_id', $userId)
            ->with('agent')
            ->latest()
            ->paginate(15);

        return view('drivers.my-drivers', compact('drivers'));
    }

    // View single driver details
    public function show($id)
    {
        $driver = Driver::with('agent')->findOrFail($id);

        return view('drivers.drivers-profile', compact('driver'));
    }

    public function edit($id)
    {
        $driver = Driver::with('user')->findOrFail($id);
        return view('drivers.edit-driver', compact('driver'));
    }

    public function update(Request $request, $id)
    {
        $driver = Driver::with('user')->findOrFail($id);
        $user   = $driver->user;

        $validated = $request->validate([
            // User fields
            'name'          => 'required|string|max:255',
            'phone_number'  => 'nullable|string|max:20',
            'gender'       => 'nullable|in:Male,Female',

            // Driver fields
            'nin'            => ['required','string','max:50', Rule::unique('drivers','nin')->ignore($driver->id)],
            'license_number' => ['required','string','max:50', Rule::unique('drivers','license_number')->ignore($driver->id)],
            'state'          => 'required|string|max:191',
            'lga'            => 'required|string|max:191',
            'park'           => 'required|string|max:191',
            'chapter'        => 'nullable|string|max:191',
            'car_make'       => 'nullable|string|max:191',
            'car_type'       => 'nullable|string|max:191',
            'car_year'       => 'nullable|digits:4',
            'car_brand'      => 'nullable|string|max:191',

            // Files (stored on users table)
            'passport'     => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'id_document'  => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:4096',
        ]);

        // Handle files on USER
        if ($request->hasFile('passport')) {
            if ($user->passport) {
                Storage::disk('public')->delete($user->passport);
            }
            $passportName = 'driver_'.$driver->unique_driver_id.'_passport.'.$request->file('passport')->getClientOriginalExtension();
            $user->passport = $request->file('passport')->storeAs('passports', $passportName, 'public');
        }

        if ($request->hasFile('id_document')) {
            if ($user->id_document) {
                Storage::disk('public')->delete($user->id_document);
            }
            $idName = 'driver_'.$driver->unique_driver_id.'_id.'.$request->file('id_document')->getClientOriginalExtension();
            $user->id_document = $request->file('id_document')->storeAs('id_documents', $idName, 'public');
        }

        // Update USER fields
        $user->name         = $validated['name'];
        $user->phone_number = $validated['phone_number'] ?? null;
        $user->gender       = $validated['gender'] ?? null;
        $user->save();

        // Update DRIVER fields
        $driver->nin            = $validated['nin'];
        $driver->license_number = $validated['license_number'];
        $driver->state          = $validated['state'];
        $driver->lga            = $validated['lga'];
        $driver->park           = $validated['park'];
        $driver->chapter        = $validated['chapter'] ?? null;
        $driver->car_make       = $validated['car_make'] ?? null;
        $driver->car_type       = $validated['car_type'] ?? null;
        $driver->car_year       = $validated['car_year'] ?? null;
        $driver->car_brand      = $validated['car_brand'] ?? null;
        $driver->save();

        return redirect()
            ->route('drivers.drivers-profile', $driver->id)
            ->with('success', 'Driver updated successfully.');
    }

    // Delete driver (Admin only)
    public function destroy($id)
    {
        $driver = Driver::findOrFail($id);

        // Optional: check if user is admin
        if (Auth::user()->role !== 'admin') {
            return redirect()->back()->with('error', 'Unauthorized action.');
        }

        $driver->delete();

        return redirect()->route('drivers.manage-drivers')->with('success', 'Driver deleted successfully.');
    }
public function search(Request $request)
{
    // Validate and sanitize input
    $validated = $request->validate([
        'query' => 'required|string|max:50|regex:/^[A-Za-z0-9\- ]+$/',
    ], [
        'query.required' => 'Please enter a search term.',
        'query.regex' => 'Invalid characters entered.',
    ]);

    $query = trim($validated['query']);

    // Search by license_number OR driver unique id
    $driver = Driver::where('license_number', $query)
        ->orWhere('unique_driver_id', $query)
        ->first();

    if ($driver) {
        return redirect()->route('drivers.drivers-profile', $driver->id);
    }

    return redirect()->back()->with('error', 'No driver found with the provided details.');
}

}
