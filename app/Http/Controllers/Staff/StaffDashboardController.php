<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Book;
use App\Models\Student;
use App\Models\BookAssignment;

class StaffDashboardController extends Controller
{
    /**
     * Display staff dashboard
     */
    public function index()
    {
        $staff = Auth::guard('web')->user();
        
        // Get basic library statistics for staff
        $stats = [
            'total_books' => Book::count(),
            'available_books' => Book::sum('available_copies') ?? 0,
            'total_students' => Student::count(),
            'active_loans' => BookAssignment::whereNull('returned_date')->count(),
            'today_assignments' => BookAssignment::whereDate('created_at', today())->count(),
            'today_returns' => BookAssignment::whereDate('returned_date', today())->count(),
            'recent_activity' => BookAssignment::with(['book', 'student'])
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get()
        ];

        return view('staff.dashboard', compact('staff', 'stats'));
    }

    /**
     * View book catalog
     */
    public function books()
    {
        $books = Book::orderBy('title')->paginate(15);
        
        return view('staff.books', compact('books'));
    }

    /**
     * View students
     */
    public function students()
    {
        $students = Student::orderBy('name')->paginate(15);
        
        return view('staff.students', compact('students'));
    }

    /**
     * View current assignments
     */
    public function assignments()
    {
        $assignments = BookAssignment::with(['book', 'student'])
            ->whereNull('returned_date')
            ->orderBy('due_date', 'asc')
            ->paginate(15);
        
        return view('staff.assignments', compact('assignments'));
    }

    /**
     * Daily activity report
     */
    public function dailyReport()
    {
        $reportData = [
            'today_assignments' => BookAssignment::with(['book', 'student'])
                ->whereDate('created_at', today())
                ->get(),
            'today_returns' => BookAssignment::with(['book', 'student'])
                ->whereDate('returned_date', today())
                ->get(),
            'due_today' => BookAssignment::with(['book', 'student'])
                ->whereNull('returned_date')
                ->whereDate('due_date', today())
                ->get(),
            'overdue_count' => BookAssignment::whereNull('returned_date')
                ->where('due_date', '<', today())
                ->count()
        ];
        
        return view('staff.daily-report', compact('reportData'));
    }

    /**
     * Help and documentation
     */
    public function help()
    {
        return view('staff.help');
    }
}
