<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * How to use in routes:
     *   ->middleware('role:admin')
     *   ->middleware('role:user')
     *
     * @param string $role  The required role, passed from the route definition
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // Step 1 — Make sure the user is authenticated at all
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'Please log in to access this page.');
        }

        $user = Auth::user();

        // Step 2 — Check if their role matches what this route requires
        if ($user->role !== $role) {

            // Step 3 — Instead of showing a 403 error,
            // redirect them to THEIR correct dashboard
            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard')
                    ->with('error', 'Access denied. Redirected to your dashboard.');
            }

            if ($user->role === 'user') {
                return redirect()->route('user.dashboard')
                    ->with('error', 'Access denied. Redirected to your dashboard.');
            }

            // Fallback — unknown role: log out and send to login
            Auth::logout();
            return redirect()->route('login')
                ->with('error', 'Unknown role. Please contact support.');
        }

        // Step 4 — Role matches, allow the request through
        return $next($request);
    }
}