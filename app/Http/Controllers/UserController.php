<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class UserController extends Controller
{

    
    // Method to show Login Form 
    public function showLogin()
    {
        return view('auth.login'); // your login.blade.php
    }
    
    // Method for log in 
   public function login(Request $request)
    {
        $incomingFields = $request->validate([
            'loginusername'=> 'required',
            'loginpassword'=> 'required'
        ]);

        if (auth()->attempt([
            'username' => $incomingFields['loginusername'], 
            'password' => $incomingFields['loginpassword']
        ])) {
            $request->session()->regenerate();

            $role = auth()->user()->role;

            switch ($role) {
                case 'superadmin':
                case 'admin':
                case 'excos':
                    return redirect()->route('dashboard')
                        ->with('success', "You have successfully logged in ({$role})");

                case 'agent':
                case 'driver':
                    return redirect()->route('dashboard')
                        ->with('success', "You have successfully logged in ({$role})");

                default:
                    return redirect()->route('dashboard')
                        ->with('success', 'You have successfully logged in');
            }
        }

        return back()->with('failure', 'Invalid login');
    }

      public function showChangePasswordForm()
    {
        return view('auth.change-password');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'new_password' => 'required|min:6|confirmed',
        ]);

        Auth::user()->update([
            'password' => Hash::make($request->new_password),
        ]);

        return back()->with('success', 'Password changed successfully');
    }


    public function logout(Request $request) {
    auth()->logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/login')->with('success', 'You have been logged out');
    }

    // Method for creating user 
    public function store(Request $request)
    {
        // Generate a random password
        $password = Str::random(8);

        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'email'        => 'required|email|unique:users',
            'username'     => 'required|string|unique:users',
            'phone_number' => 'nullable|string|max:15',
            'gender'       => 'nullable|in:Male,Female',
            'role'         => 'required|in:superadmin,admin',
            'passport'     => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'id_document'  => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        // Store files with username in filename
        if ($request->hasFile('passport')) {
            $passportName = $validated['username'] . '_passport.' . $request->file('passport')->getClientOriginalExtension();
            $validated['passport'] = $request->file('passport')->storeAs('passports', $passportName, 'public');
        }

        if ($request->hasFile('id_document')) {
            $idName = $validated['username'] . '_id.' . $request->file('id_document')->getClientOriginalExtension();
            $validated['id_document'] = $request->file('id_document')->storeAs('id_documents', $idName, 'public');
        }

                // Prevent non-superadmins from creating superadmin accounts
        if ($validated['role'] === 'superadmin' && auth()->user()->role !== 'superadmin') {
            return back()->with('failure', 'Only a superadmin can create another superadmin.');
        }
        
        // creat user 
        $user = User::create([
            'name'         => $validated['name'],
            'email'        => $validated['email'],
            'username'     => $validated['username'],
            'phone_number' => $validated['phone_number'] ?? null,
            'gender'       => $validated['gender'] ?? null,
            'role'         => $validated['role'],
            'passport'     => $validated['passport'] ?? null,
            'id_document'  => $validated['id_document'] ?? null,
            'password'     => $validated['role'] !== 'driver' ? Hash::make($password) : null,
        ]);

        $currentUserRole = auth()->user()->role;

        // Superadmin can create anything — no restriction
        if ($currentUserRole === 'superadmin') {
            // No role restriction
        }
        // Admin cannot create superadmin
        elseif ($currentUserRole === 'admin' && $validated['role'] === 'superadmin') {
            return back()->with('failure', 'Admins cannot create a Superadmin.');
        }
        // Non-admins cannot create superadmin or admin
        elseif (!in_array($currentUserRole, ['superadmin', 'admin']) && in_array($validated['role'], ['superadmin', 'admin'])) {
            return back()->with('failure', 'You do not have permission to create this role.');
        }

        return redirect()
            ->route('users.manage-user')
            ->with('success', "User created successfully. Temp password: $password");
    }

    // Method for get Users in Manage Users
    public function manageUsers()
    {
        $users = User::whereIn('role', ['admin', 'superadmin'])->get();

        return view('users.manage-user', compact('users'));
    }


    // View Create User Page 
    public function create()
    {
        return view('users.create-user');
    }

    //Delete User
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // Prevent admin from deleting super_admin or admin
        if (auth()->user()->role === 'admin' && in_array($user->role, ['super_admin', 'admin'])) {
            return redirect()->back()->with('error', 'You are not allowed to delete this user.');
        }

        // Prevent anyone except super_admin from deleting super_admin
        if ($user->role === 'super_admin' && auth()->user()->role !== 'super_admin') {
            return redirect()->back()->with('error', 'You are not allowed to delete a super admin.');
        }

        $user->delete();

        return redirect('/dashboard/users')->with('success', 'User deleted successfully');

    }

    // Get Edit Page
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('users.edit-user', compact('user'));
    }

    // Update user method
public function update(Request $request, $id)
{
    $user = User::findOrFail($id);

    $request->validate([
        'name' => 'required|string|max:255',
        'phone_number' => 'required|string|max:15',
        'email' => 'required|email|unique:users,email,' . $user->id,
        'gender' => 'required|string|in:Male,Female',
        'role' => 'required|string|in:superadmin,admin',
        'passport' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'id_document' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    // Handle file uploads
    if ($request->hasFile('passport')) {
        $passportPath = $request->file('passport')->store('passports', 'public');
        $user->passport = $passportPath;
    }

    if ($request->hasFile('id_document')) {
        $idPath = $request->file('id_document')->store('id_documents', 'public');
        $user->id_document = $idPath;
    }

    // Update user details
    $user->name = $request->name;
    $user->phone_number = $request->phone_number;
    $user->email = $request->email;
    $user->gender = $request->gender;
    $user->role = $request->role;
    $user->save();

    return redirect()->back()->with('success', 'User updated successfully!');
}





}
