<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Student;
use App\Models\BookAssignment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LibraryWebController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:web');
    }

    // Books Management
    public function booksIndex()
    {
        $books = Book::orderBy('created_at', 'desc')->get();
        return view('books.index', compact('books'));
    }

    public function booksCreate()
    {
        return view('books.create');
    }

    public function booksStore(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'isbn' => 'required|string|unique:books,isbn',
            'published_year' => 'required|integer|min:1000|max:' . date('Y'),
            'available_copies' => 'required|integer|min:0',
        ]);

        Book::create($request->all());

        return redirect()->route('books.index')->with('success', 'Book added successfully!');
    }

    public function booksEdit($id)
    {
        $book = Book::findOrFail($id);
        return view('books.edit', compact('book'));
    }

    public function booksUpdate(Request $request, $id)
    {
        $book = Book::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'isbn' => 'required|string|unique:books,isbn,' . $book->id,
            'published_year' => 'required|integer|min:1000|max:' . date('Y'),
            'available_copies' => 'required|integer|min:0',
        ]);

        $book->update($request->all());

        return redirect()->route('books.index')->with('success', 'Book updated successfully!');
    }

    public function booksDestroy($id)
    {
        $book = Book::findOrFail($id);
        
        // Check if book has active assignments
        $activeAssignments = BookAssignment::where('book_id', $id)->whereNull('returned_date')->count();
        
        if ($activeAssignments > 0) {
            return redirect()->route('books.index')->with('error', 'Cannot delete book. It has active assignments.');
        }

        $book->delete();

        return redirect()->route('books.index')->with('success', 'Book deleted successfully!');
    }

    // Students Management
    public function studentsIndex()
    {
        $students = Student::orderBy('created_at', 'desc')->get();
        return view('students.index', compact('students'));
    }

    public function studentsCreate()
    {
        return view('students.create');
    }

    public function studentsStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email',
            'student_id' => 'required|string|unique:students,student_id',
            'phone' => 'nullable|string|max:20',
        ]);

        Student::create($request->all());

        return redirect()->route('students.index')->with('success', 'Student registered successfully!');
    }

    // Book Assignments
    public function assignmentsIndex()
    {
        $assignments = BookAssignment::with(['book', 'student'])
            ->orderBy('created_at', 'desc')
            ->get();
        return view('assignments.index', compact('assignments'));
    }

    public function assignmentsCreate()
    {
        $books = Book::where('available_copies', '>', 0)->get();
        $students = Student::orderBy('name')->get();
        return view('assignments.create', compact('books', 'students'));
    }

    public function assignmentsStore(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'student_id' => 'required|exists:students,id',
            'assigned_date' => 'required|date',
            'due_date' => 'required|date|after:assigned_date',
        ]);

        $book = Book::find($request->book_id);
        
        // Check if book is available
        if ($book->available_copies <= 0) {
            return redirect()->back()->with('error', 'No copies available for this book!');
        }

        // Check if student already has this book
        $existingAssignment = BookAssignment::where('book_id', $request->book_id)
            ->where('student_id', $request->student_id)
            ->whereNull('returned_date')
            ->first();

        if ($existingAssignment) {
            return redirect()->back()->with('error', 'Student already has this book assigned!');
        }

        BookAssignment::create($request->all());
        
        // Decrease available copies
        $book->decrement('available_copies');

        return redirect()->route('assignments.index')->with('success', 'Book assigned successfully!');
    }

    public function returnsIndex()
    {
        $activeAssignments = BookAssignment::with(['book', 'student'])
            ->whereNull('returned_date')
            ->orderBy('due_date')
            ->get();
        return view('returns.index', compact('activeAssignments'));
    }

    public function returnsStore(Request $request)
    {
        $request->validate([
            'assignment_id' => 'required|exists:book_assignments,id',
        ]);

        $assignment = BookAssignment::findOrFail($request->assignment_id);
        
        if ($assignment->returned_date) {
            return redirect()->back()->with('error', 'This book has already been returned!');
        }

        $assignment->update([
            'returned_date' => now(),
        ]);
        
        // Increase available copies
        $assignment->book->increment('available_copies');

        return redirect()->route('returns.index')->with('success', 'Book returned successfully!');
    }
}