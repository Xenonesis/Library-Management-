<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Enums\UserRole;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @param  mixed  ...$roles
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $user = Auth::guard('web')->user();

        if (!$user) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthenticated'], 401);
            }
            return redirect()->route('login')->with('error', 'Please login to access this page.');
        }

        // Check if user is active
        if (!$user->is_active) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Account is inactive'], 403);
            }
            return redirect()->route('login')->with('error', 'Your account has been deactivated. Please contact an administrator.');
        }

        // Convert string roles to UserRole enums
        $allowedRoles = collect($roles)->map(function ($role) {
            return is_string($role) ? UserRole::from($role) : $role;
        })->toArray();

        // Check if user has any of the required roles
        if (!empty($allowedRoles) && !in_array($user->role, $allowedRoles)) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Insufficient permissions'], 403);
            }
            
            // Redirect based on user role
            return $this->redirectBasedOnRole($user);
        }

        return $next($request);
    }

    /**
     * Redirect user based on their role
     */
    private function redirectBasedOnRole($user)
    {
        $message = 'You do not have permission to access this page.';
        
        return match($user->role) {
            UserRole::ADMIN => redirect()->route('admin.dashboard')->with('error', $message),
            UserRole::LIBRARIAN => redirect()->route('librarian.dashboard')->with('error', $message),
            UserRole::STUDENT => redirect()->route('student.dashboard')->with('error', $message),
            UserRole::STAFF => redirect()->route('staff.dashboard')->with('error', $message),
            default => redirect()->route('dashboard')->with('error', $message),
        };
    }
}
