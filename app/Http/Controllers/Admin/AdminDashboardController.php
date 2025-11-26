<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Librarian;
use App\Models\Book;
use App\Models\Student;
use App\Models\BookAssignment;
use App\Enums\UserRole;

class AdminDashboardController extends Controller
{
    /**
     * Display admin dashboard
     */
    public function index()
    {
        $admin = Auth::guard('web')->user();
        
        // Get comprehensive statistics for admin
        $stats = [
            'total_users' => Librarian::count(),
            'active_users' => Librarian::active()->count(),
            'admin_users' => Librarian::byRole(UserRole::ADMIN)->count(),
            'librarian_users' => Librarian::byRole(UserRole::LIBRARIAN)->count(),
            'student_users' => Librarian::byRole(UserRole::STUDENT)->count(),
            'staff_users' => Librarian::byRole(UserRole::STAFF)->count(),
            'total_books' => Book::count(),
            'total_students' => Student::count(),
            'active_loans' => BookAssignment::whereNull('returned_date')->count(),
            'available_books' => Book::sum('available_copies') ?? 0,
            'recent_logins' => Librarian::active()
                ->whereNotNull('last_login_at')
                ->orderBy('last_login_at', 'desc')
                ->limit(5)
                ->get()
        ];

        return view('admin.dashboard', compact('admin', 'stats'));
    }

    /**
     * User management page
     */
    public function users()
    {
        $users = Librarian::with([])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.users', compact('users'));
    }

    /**
     * System settings page
     */
    public function settings()
    {
        return view('admin.settings');
    }

    /**
     * System reports page
     */
    public function reports()
    {
        $reportData = [
            'user_activity' => Librarian::selectRaw('role, COUNT(*) as count')
                ->groupBy('role')
                ->get(),
            'monthly_registrations' => Librarian::selectRaw('MONTH(created_at) as month, COUNT(*) as count')
                ->whereYear('created_at', now()->year)
                ->groupBy('month')
                ->get(),
            'book_statistics' => [
                'most_borrowed' => BookAssignment::selectRaw('book_id, COUNT(*) as times_borrowed')
                    ->groupBy('book_id')
                    ->orderBy('times_borrowed', 'desc')
                    ->limit(10)
                    ->with('book')
                    ->get()
            ]
        ];

        return view('admin.reports', compact('reportData'));
    }
}
