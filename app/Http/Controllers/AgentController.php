<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Agent;
use App\Models\Driver;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class AgentController extends Controller
{
    // List all agents
    public function manageAgents()
    {
        $agents = Agent::with('user')->get();
        return view('agents.manage-agents', compact('agents'));
    }

    // Create agent form
    public function createAgent()
    {
        $authUser = auth()->user();
        if ($authUser->role === 'agent') {
            abort(403, 'You are not allowed to create agents.');
        }
        return view('agents.create-agent');
    }

    // Store new agent
  public function storeAgent(Request $request)
    {
        $authUser = auth()->user();
        if ($authUser->role === 'agent') {
            abort(403, 'You are not allowed to create agents.');
        }

        $validatedUser = $request->validate([
            'name'         => 'required|string|max:255',
            'email'        => 'required|email|unique:users',
            'username'     => 'required|string|unique:users',
            'phone_number' => 'nullable|string|max:15',
            'gender'       => 'nullable|in:Male,Female',
            'passport'     => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'id_document'  => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $validatedAgent = $request->validate([
            'state'   => 'required|string|max:255',
            'lga'     => 'required|string|max:255',
            'chapter' => 'required|string|max:255',
        ]);

        $role = 'agent';

        // Handle files
        if ($request->hasFile('passport')) {
            $passportName = $validatedUser['username'] . '_passport.' . $request->file('passport')->getClientOriginalExtension();
            $validatedUser['passport'] = $request->file('passport')->storeAs('passports', $passportName, 'public');
        }

        if ($request->hasFile('id_document')) {
            $idName = $validatedUser['username'] . '_id.' . $request->file('id_document')->getClientOriginalExtension();
            $validatedUser['id_document'] = $request->file('id_document')->storeAs('id_documents', $idName, 'public');
        }

        // Generate password
        $password = Str::random(8);

        // Create user
        $user = User::create([
            'name'        => $validatedUser['name'],
            'email'       => $validatedUser['email'],
            'username'    => $validatedUser['username'],
            'phone_number'=> $validatedUser['phone_number'] ?? null,
            'gender'      => $validatedUser['gender'] ?? null,
            'role'        => $role,
            'passport'    => $validatedUser['passport'] ?? null,
            'id_document' => $validatedUser['id_document'] ?? null,
            'password'    => bcrypt($password),
        ]);

        // Create agent profile
        Agent::create([
            'user_id' => $user->id,
            'state'   => $validatedAgent['state'],
            'lga'     => $validatedAgent['lga'],
            'chapter' => $validatedAgent['chapter'],
        ]);

        return redirect()->route('agents.manage-agents')
            ->with('success', "Agent created successfully. Temp password: $password");
    }

    // Delete agent
    public function destroy($id)
    {
        $user = User::findOrFail($id);

    // Delete the agent record if it exists
    $agent = Agent::where('user_id', $user->id)->first();
    if ($agent) {
        $agent->delete();
    }

    // Delete the agent record
    $user->delete();

        return redirect()->route('agents.manage-agents')->with('success', 'Agent deleted successfully.');
    }

    // Edit agent record 
        public function edit($id)
    {
        $agent = Agent::with('user')->findOrFail($id);
        return view('agents.edit-agent', compact('agent'));
    }
public function updateAgent(Request $request, $id)
{
    // Find the user
    $user = User::findOrFail($id);

    // Validation
    $request->validate([
        'name' => 'required|string|max:255',
        'phone_number' => 'required|string|max:15',
        'email' => 'required|email|unique:users,email,' . $user->id,
        'state' => 'required|string|max:255',
        'lga' => 'required|string|max:255',
        'chapter' => 'required|string|max:255',
        'passport' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'id_document' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    // Update user info
    $user->name = $request->name;
    $user->phone_number = $request->phone_number;
    $user->email = $request->email;

    // Handle passport upload
    if ($request->hasFile('passport')) {
        $path = $request->file('passport')->storeAs('passports', $passportName, 'public');
        $user->passport = $path;
    }

    // Handle ID document upload
    if ($request->hasFile('id_document')) {
        $path = $request->file('id_document')->storeAs('passports', $passportName, 'public');
        $user->id_document = $path;
    }

    $user->save(); // ✅ Save updates to User table

    // Update related agent record
    $agent = Agent::where('user_id', $user->id)->firstOrFail();
    $agent->state = $request->state;
    $agent->lga = $request->lga;
    $agent->chapter = $request->chapter;
    $agent->save();

    return redirect()->back()->with('success', 'Agent updated successfully!');
}

public function dashboard() 
{
    $agent = auth()->user(); // Logged in agent
    
    // Count drivers registered by this agent
    $myDriverCount = Driver::where('agent_id', $agent->id)->count();

    return view('agent.dashboard', compact('myDriverCount'));
}



}