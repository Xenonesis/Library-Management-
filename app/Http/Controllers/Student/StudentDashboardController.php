<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Book;
use App\Models\BookAssignment;

class StudentDashboardController extends Controller
{
    /**
     * Display student dashboard
     */
    public function index()
    {
        $student = Auth::guard('web')->user();
        
        // Get student-specific statistics (assuming student_id relationship)
        $stats = [
            'available_books' => Book::where('available_copies', '>', 0)->count(),
            'total_books' => Book::count(),
            'my_borrowed_books' => $this->getStudentBorrowedCount($student),
            'my_overdue_books' => $this->getStudentOverdueCount($student),
            'my_reading_history' => $this->getStudentHistory($student),
            'popular_books' => Book::select('books.*')
                ->join('book_assignments', 'books.id', '=', 'book_assignments.book_id')
                ->selectRaw('books.*, COUNT(book_assignments.id) as borrow_count')
                ->groupBy('books.id')
                ->orderBy('borrow_count', 'desc')
                ->limit(5)
                ->get()
        ];

        return view('student.dashboard', compact('student', 'stats'));
    }

    /**
     * Browse available books
     */
    public function books()
    {
        $books = Book::where('available_copies', '>', 0)
            ->orderBy('title')
            ->paginate(15);
        
        return view('student.books', compact('books'));
    }

    /**
     * My borrowed books
     */
    public function myBooks()
    {
        $student = Auth::guard('web')->user();
        
        $borrowedBooks = BookAssignment::with('book')
            ->where('student_email', $student->email) // Assuming email-based relationship
            ->whereNull('returned_date')
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        
        return view('student.my-books', compact('borrowedBooks'));
    }

    /**
     * My reading history
     */
    public function history()
    {
        $student = Auth::guard('web')->user();
        
        $history = BookAssignment::with('book')
            ->where('student_email', $student->email) // Assuming email-based relationship
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        
        return view('student.history', compact('history'));
    }

    /**
     * Search books
     */
    public function search(Request $request)
    {
        $query = $request->get('q');
        
        $books = Book::where(function($q) use ($query) {
            $q->where('title', 'LIKE', "%{$query}%")
              ->orWhere('author', 'LIKE', "%{$query}%")
              ->orWhere('isbn', 'LIKE', "%{$query}%");
        })
        ->where('available_copies', '>', 0)
        ->orderBy('title')
        ->paginate(15);
        
        return view('student.search', compact('books', 'query'));
    }

    /**
     * Get student's borrowed book count
     */
    private function getStudentBorrowedCount($student)
    {
        return BookAssignment::where('student_email', $student->email)
            ->whereNull('returned_date')
            ->count();
    }

    /**
     * Get student's overdue book count
     */
    private function getStudentOverdueCount($student)
    {
        return BookAssignment::where('student_email', $student->email)
            ->whereNull('returned_date')
            ->where('due_date', '<', now())
            ->count();
    }

    /**
     * Get student's reading history count
     */
    private function getStudentHistory($student)
    {
        return BookAssignment::where('student_email', $student->email)->count();
    }
}
