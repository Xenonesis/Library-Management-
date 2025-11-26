<?php

namespace App\Http\Controllers;

use App\Models\Librarian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class WebAuthController extends Controller
{
    /**
     * Show the login form
     */
    public function showLogin()
    {
        // If already authenticated, redirect to dashboard
        if (Auth::guard('web')->check()) {
            return redirect()->route('dashboard');
        }
        
        return view('login');
    }

    /**
     * Show the registration form
     */
    public function showRegister()
    {
        // If already authenticated, redirect to dashboard
        if (Auth::guard('web')->check()) {
            return redirect()->route('dashboard');
        }
        
        return view('register');
    }

    /**
     * Handle login form submission
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $librarian = Librarian::where('email', $request->email)->first();

        if (! $librarian || ! Hash::check($request->password, $librarian->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        // Check if account is active
        if (!$librarian->is_active) {
            throw ValidationException::withMessages([
                'email' => ['Your account has been deactivated. Please contact an administrator.'],
            ]);
        }

        // Log in the librarian using the web guard
        Auth::guard('web')->login($librarian, $request->filled('remember'));
        
        // Update last login timestamp
        $librarian->updateLastLogin();
        
        $request->session()->regenerate();

        // Redirect based on user role
        $redirectRoute = $this->getRedirectRouteByRole($librarian->role);
        
        return redirect()->intended($redirectRoute)->with('success', "Welcome back, {$librarian->getRoleDisplayName()}!");
    }

    /**
     * Get redirect route based on user role
     */
    private function getRedirectRouteByRole($role): string
    {
        return match($role) {
            \App\Enums\UserRole::ADMIN => route('admin.dashboard'),
            \App\Enums\UserRole::LIBRARIAN => route('librarian.dashboard'),
            \App\Enums\UserRole::STUDENT => route('student.dashboard'),
            \App\Enums\UserRole::STAFF => route('staff.dashboard'),
            default => route('dashboard'),
        };
    }

    /**
     * Handle registration form submission
     */
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:librarians',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:' . implode(',', \App\Enums\UserRole::values()),
        ]);

        $librarian = Librarian::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'is_active' => true, // New registrations are active by default
        ]);

        // Update last login timestamp
        $librarian->updateLastLogin();

        // Log in the newly registered librarian
        Auth::guard('web')->login($librarian);
        
        $request->session()->regenerate();

        // Redirect based on user role
        $redirectRoute = $this->getRedirectRouteByRole($librarian->role);

        return redirect()->intended($redirectRoute)->with('success', 'Registration successful! Welcome to the Library Management System!');
    }

    /**
     * Handle logout
     */
    public function logout(Request $request)
    {
        Auth::guard('web')->logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'You have been logged out successfully.');
    }

    /**
     * Show the dashboard
     */
    public function dashboard()
    {
        $librarian = Auth::guard('web')->user();
        
        // Get some basic statistics
        $totalBooks = \App\Models\Book::count();
        $totalStudents = \App\Models\Student::count();
        $activeAssignments = \App\Models\BookAssignment::whereNull('returned_date')->count();
        $availableBooks = \App\Models\Book::sum('available_copies');

        return view('dashboard', compact('librarian', 'totalBooks', 'totalStudents', 'activeAssignments', 'availableBooks'));
    }

    /**
     * Get real-time library statistics
     */
    public function getStatistics()
    {
        try {
            $statistics = [
                'totalBooks' => \App\Models\Book::count(),
                'totalStudents' => \App\Models\Student::count(),
                'activeLoans' => \App\Models\BookAssignment::whereNull('returned_date')->count(),
                'availableBooks' => \App\Models\Book::sum('available_copies') ?? 0,
                'lastUpdated' => now()->toISOString()
            ];

            return response()->json([
                'success' => true,
                'data' => $statistics
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch statistics'
            ], 500);
        }
    }
}