<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Student;
use App\Models\BookAssignment;
use Illuminate\Http\Request;

class BookAssignmentController extends Controller
{
    public function assignBook(Request $request)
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
            return response()->json(['message' => 'No copies available for this book'], 400);
        }

        $assignment = BookAssignment::create($request->all());
        
        // Decrease available copies
        $book->decrement('available_copies');

        return response()->json($assignment, 201);
    }

    public function returnBook(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'student_id' => 'required|exists:students,id',
        ]);

        $assignment = BookAssignment::where('book_id', $request->book_id)
            ->where('student_id', $request->student_id)
            ->whereNull('returned_date')
            ->first();

        if (!$assignment) {
            return response()->json(['message' => 'No active assignment found for this book and student'], 404);
        }

        $assignment->update([
            'returned_date' => now(),
        ]);
        
        // Increase available copies
        $book = Book::find($request->book_id);
        $book->increment('available_copies');

        return response()->json($assignment, 200);
    }
}