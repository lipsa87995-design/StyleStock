<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string[]  ...$roles
     * @return mixed
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // 1. Check if user is logged in
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Please log in to continue.');
        }

        $user = Auth::user();

        // 2. Parse allowed roles (handles both role:admin,staff and multiple arguments)
        $allowedRoles = [];
        foreach ($roles as $roleArg) {
            foreach (explode(',', $roleArg) as $r) {
                $trimmed = trim($r);
                if ($trimmed !== '') {
                    $allowedRoles[] = $trimmed;
                }
            }
        }

        // 3. Verify user's actual role
        if (!in_array($user->role, $allowedRoles, true)) {
            // Customer trying to access Admin or Staff routes
            if ($user->role === 'customer') {
                return redirect()->route('client.home')
                    ->with('error', 'Unauthorized access! You do not have permission to view that section.');
            }

            // Staff trying to access exclusive Admin routes (e.g. Admin Dashboard / Reports)
            if ($user->role === 'staff') {
                return redirect()->route('admin.pos')
                    ->with('error', 'Access denied! Executive Administrator privileges required.');
            }

            // Fallback for any other unauthorized attempt
            return redirect()->route('client.home')
                ->with('error', 'Unauthorized access.');
        }

        return $next($request);
    }
}
