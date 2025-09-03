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

        // Log in the librarian using the web guard
        Auth::guard('web')->login($librarian);
        
        $request->session()->regenerate();

        return redirect()->intended('/dashboard')->with('success', 'Welcome to Library Management System!');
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
}