<?php

namespace App\Http\Controllers\Librarian;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Book;
use App\Models\Student;
use App\Models\BookAssignment;

class LibrarianDashboardController extends Controller
{
    /**
     * Display librarian dashboard
     */
    public function index()
    {
        $librarian = Auth::guard('web')->user();
        
        // Get library-focused statistics
        $stats = [
            'total_books' => Book::count(),
            'available_books' => Book::sum('available_copies') ?? 0,
            'borrowed_books' => max(0, (Book::sum('total_copies') ?? 0) - (Book::sum('available_copies') ?? 0)),
            'total_students' => Student::count(),
            'active_loans' => BookAssignment::whereNull('returned_date')->count(),
            'overdue_books' => BookAssignment::whereNull('returned_date')
                ->where('due_date', '<', now())
                ->count(),
            'today_returns' => BookAssignment::whereDate('returned_date', today())->count(),
            'recent_assignments' => BookAssignment::with(['book', 'student'])
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get()
        ];

        return view('librarian.dashboard', compact('librarian', 'stats'));
    }

    /**
     * Book management page
     */
    public function books()
    {
        $books = Book::orderBy('title')->paginate(15);
        
        return view('librarian.books', compact('books'));
    }

    /**
     * Student management page
     */
    public function students()
    {
        $students = Student::orderBy('name')->paginate(15);
        
        return view('librarian.students', compact('students'));
    }

    /**
     * Book assignments page
     */
    public function assignments()
    {
        $assignments = BookAssignment::with(['book', 'student'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        
        return view('librarian.assignments', compact('assignments'));
    }

    /**
     * Returns management page
     */
    public function returns()
    {
        $activeLoans = BookAssignment::with(['book', 'student'])
            ->whereNull('returned_date')
            ->orderBy('due_date', 'asc')
            ->paginate(15);
        
        return view('librarian.returns', compact('activeLoans'));
    }

    /**
     * Overdue books page
     */
    public function overdue()
    {
        $overdueBooks = BookAssignment::with(['book', 'student'])
            ->whereNull('returned_date')
            ->where('due_date', '<', now())
            ->orderBy('due_date', 'asc')
            ->paginate(15);
        
        return view('librarian.overdue', compact('overdueBooks'));
    }
}
