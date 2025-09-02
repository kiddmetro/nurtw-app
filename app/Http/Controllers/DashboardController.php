<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Driver;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
{
    if (! auth()->check()) {
        return redirect()->route('login');
    }

    // Counts
    $agentsCount      = User::where('role', 'agent')->count();
    $excosCount       = User::where('role', 'excos')->count();
    $driversCount     = Driver::count();
    $adminsCount      = User::where('role', 'admin')->count();
    $superadminsCount = User::where('role', 'superadmin')->count();

   $myDriverCount = 0;

    if (auth()->user()->role === 'agent') {
        $myDriverCount = Driver::where('agent_id', auth()->id())->count();
    }


    // Get 3 newest registered drivers (ordered by created_at from drivers table)
    $drivers = Driver::with('user')
        ->latest()
        ->take(3)
        ->get();

    $sharedData = compact(
        'agentsCount',
        'excosCount',
        'driversCount',
        'adminsCount',
        'superadminsCount',
        'drivers',
        'myDriverCount'
    );

    $role = auth()->user()->role;

    $roleViewMap = [
        'superadmin' => 'dashboard.admin',
        'admin'      => 'dashboard.admin',
        'excos'      => 'dashboard.excos',
        'agent'      => 'dashboard.agents',
    ];

    if (isset($roleViewMap[$role]) && view()->exists($roleViewMap[$role])) {
        return view($roleViewMap[$role], $sharedData);
    }

    return view('dashboard', $sharedData);
}

}
