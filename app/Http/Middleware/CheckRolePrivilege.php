<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckRolePrivilege
{
    /**
     * Handle an incoming request.
     * $roles = array of allowed roles
     */
    public function handle(Request $request, Closure $next, $roles = null)
    {
        $user = auth()->user();

        // If roles were passed, check them
        if ($roles) {
            $rolesArr = explode('|', $roles);
            if (!in_array($user->role, $rolesArr)) {
                abort(403, 'Unauthorized: Insufficient Role');
            }
        }

        return $next($request);
    }
}
