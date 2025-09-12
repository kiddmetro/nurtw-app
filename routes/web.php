<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\MustBeLoggedIn;
use App\Http\Controllers\ExcoController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AgentController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;

// Route root page to login 
Route::get('/', function () {
    return redirect()->route('login');
});


// Guest routes
Route::middleware(['guest', 'nocache'])->group(function () {
    Route::get('/login', [UserController::class, 'showLogin'])->name('login');
    Route::post('/login', [UserController::class, 'login'])->name('login.submit');
});

// PUBLIC ROUTE 
// Search for Driver  
Route::get('/drivers/search', [DriverController::class, 'search'])->name('drivers.search');
Route::get('/search-driver', function () { return view('search-driver');})->name('search-driver');

//Individual Profile Driver
Route::get('/drivers/{id}', [DriverController::class, 'show'])->name('drivers.drivers-profile');

// Protected routes - must be logged in
Route::middleware(['mustBeLoggedIn', 'nocache'])->prefix('dashboard')->group(function () {

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [UserController::class, 'logout'])->name('logout');

    // Manage Users - admin, superadmin, excos
    Route::middleware('checkRolePrivilege:superadmin|admin|excos')->group(function () {
        Route::get('/users', [UserController::class, 'manageUsers'])->name('users.manage-user');
    });

    // Create User - only superadmin 
    Route::middleware('checkRolePrivilege:superadmin')->group(function () {
        Route::get('/users/create', [UserController::class, 'create'])->name('users.create-user');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
    });

    // Manage Excos - only superadmin, admin, and excos
    Route::middleware('checkRolePrivilege:superadmin|admin|excos')->group(function () {
        Route::get('/excos', [ExcoController::class, 'manageExcos'])->name('excos.manage-excos');
        Route::get('/excos/create', [ExcoController::class, 'createExco'])->name('excos.create-excos');
        Route::post('/excos', [ExcoController::class, 'storeExco'])->name('excos.store-excos');
    });

    // Manage Excos - only for excos
    Route::middleware('checkRolePrivilege:superadmin|admin|excos')->group(function () {
        Route::get('/excos', [ExcoController::class, 'manageExcos'])->name('excos.manage-excos');
    });

    Route::middleware(['checkRolePrivilege:superadmin|admin'])->group(function () {
    Route::get('/agents', [AgentController::class, 'manageAgents'])->name('agents.manage-agents');
    Route::get('/agents/create', [AgentController::class, 'createAgent'])->name('agents.create-agent');
    Route::post('/agents', [AgentController::class, 'storeAgent'])->name('agents.store-agent');
    });

     // Editing Admins and Superadmins 
    Route::middleware('checkRolePrivilege:superadmin')->group(function () {
        Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit-user');
        Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
    });

    // Deleting For Admins
    Route::middleware('checkRolePrivilege:superadmin')->group(function () {
        Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');
    });

    Route::middleware('checkRolePrivilege:superadmin|admin')->group(function () {
        // Deleting For Excos
        Route::delete('/excos/{id}', [ExcoController::class, 'destroy'])->name('excos.destroy');

        // Deleting For Agents
        Route::delete('/agents/{id}', [AgentController::class, 'destroy'])->name('agents.destroy');
    });

    Route::middleware('checkRolePrivilege:superadmin|admin')->group(function () {
       // Editing Agents
        Route::get('/agents/{id}/edit', [AgentController::class, 'edit'])->name('agents.edit-agent');
        // Update Agent
        Route::put('/agents/{user}/update', [AgentController::class, 'updateAgent'])->name('agents.update');


        // Editing Excos
        Route::get('/excos/{id}/edit', [ExcoController::class, 'edit'])->name('excos.edit-exco');
        Route::put('/excos/{id}/update', [ExcoController::class, 'update'])->name('excos.update');


    });

        // Manage Drivers - only superadmin, admin, and agents can register drivers
    Route::middleware('checkRolePrivilege:superadmin|admin|agent')->group(function () {
        // Show create form
        Route::get('/drivers/create', [DriverController::class, 'createDriver'])->name('drivers.create-driver');

        // Store new driver
        Route::post('/drivers', [DriverController::class, 'storeDriver'])->name('drivers.store');

        // Agent Driver list 
        Route::get('/my-drivers', [DriverController::class, 'myDrivers'])->name('drivers.my-drivers');
    });

    Route::middleware('checkRolePrivilege:superadmin|admin')->group(function () {
        // Show all drivers
        Route::get('/drivers', [DriverController::class, 'manageDrivers'])->name('drivers.manage-drivers');

        // Edit driver
        Route::get('/drivers/{id}/edit', [DriverController::class, 'edit'])->name('drivers.edit-driver');

        // Update driver
        Route::put('/drivers/{id}/update', [DriverController::class, 'update'])->name('drivers.update');

        // Delete driver
        Route::delete('/drivers/{id}', [DriverController::class, 'destroy'])->name('drivers.destroy');
    });


    Route::get('/change-password', [UserController::class, 'showChangePasswordForm'])->name('change-password');
    Route::post('/change-password', [UserController::class, 'updatePassword'])->name('update-password');

    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');

});


