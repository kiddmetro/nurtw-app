<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Str;

class ExcoController extends Controller
{
    // List all users with role 'excos'
    public function manageExcos()
    {
           $excos = User::where('role', 'excos')
                ->orderBy('id', 'desc') // 👈 newest first
                ->get();
        return view('excos.manage-excos', compact('excos'));
    }

    // Show create EXCO form
    public function createExco()
    {
        return view('excos.create-excos');
    }

    // Store new EXCO user
    public function storeExco(Request $request)
    {
        $authUser = auth()->user();

        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'email'        => 'required|email|unique:users',
            'username'     => 'required|string|unique:users',
            'phone_number' => 'nullable|string|max:15',
            'gender'       => 'nullable|in:Male,Female',
            'passport'     => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'id_document'  => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $role = 'excos';

        // Optional: Restrict EXCO role creation
        if ($authUser->role === 'excos' && $role !== 'excos') {
            return back()->withErrors(['role' => 'You can only create EXCO users']);
        }

        // Handle files
        if ($request->hasFile('passport')) {
            $passportName = $validated['username'] . '_passport.' . $request->file('passport')->getClientOriginalExtension();
            $validated['passport'] = $request->file('passport')->storeAs('passports', $passportName, 'public');
        }

        if ($request->hasFile('id_document')) {
            $idName = $validated['username'] . '_id.' . $request->file('id_document')->getClientOriginalExtension();
            $validated['id_document'] = $request->file('id_document')->storeAs('id_documents', $idName, 'public');
        }

        // Generate temp password
        $password = Str::random(8);

        $user = User::create([
            'name'        => $validated['name'],
            'email'       => $validated['email'],
            'username'    => $validated['username'],
            'phone_number'=> $validated['phone_number'] ?? null,
            'gender'      => $validated['gender'] ?? null,
            'role'        => $role,
            'passport'    => $validated['passport'] ?? null,
            'id_document' => $validated['id_document'] ?? null,
            'password'    => bcrypt($password),
        ]);

        return redirect()->route('excos.manage-excos')
            ->with('success', "EXCO created successfully. Temp password: $password");
    }

    // Delete excos
    public function destroy($id)
    {
        if (!in_array(auth()->user()->role, ['superadmin', 'admin'])) {
            return redirect()->back()->with('error', 'Unauthorized action.');
        }

        $exco = User::where('role', 'excos')->findOrFail($id);
        $exco->delete();

        return redirect()->route('excos.manage-excos')->with('success', 'Exco deleted successfully.');
    }

    // Edit Exco
    public function edit($id)
    {
        $exco = User::where('role', 'excos')->findOrFail($id);
        return view('excos.edit-exco', compact('exco'));
    }

    public function update(Request $request, $id)
    {
        $exco = User::where('role', 'excos')->findOrFail($id);

    $request->validate([
        'name' => 'required|string|max:255',
        'username' => 'required|string|max:50|unique:users,username,' . $exco->id,
        'phone_number' => 'required|string|max:15',
        'email' => 'required|email|unique:users,email,' . $exco->id,
        'gender' => 'required|string',
        'passport' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'id_document' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    // Update user fields
    $exco->name = $request->name;
    $exco->username = $request->username;
    $exco->phone_number = $request->phone_number;
    $exco->email = $request->email;
    $exco->gender = $request->gender;
    $exco->role = $request->role;

    // Handle passport upload
    if ($request->hasFile('passport')) {
        $path = $request->file('passport')->store('passports', 'public');
        $exco->passport = $path;
    }

    // Handle ID document upload
    if ($request->hasFile('id_document')) {
        $path = $request->file('id_document')->store('ids', 'public');
        $exco->id_document = $path;
    }

    $exco->save();

        return redirect()->back()->with('success', 'Exco updated successfully!');
    }


}
