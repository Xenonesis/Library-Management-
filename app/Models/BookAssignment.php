<?php

namespace App\Models;

class BookAssignment extends BaseModel
{
    protected $fillable = [
        'book_id',
        'student_id',
        'assigned_date',
        'due_date',
        'returned_date',
    ];

    protected $casts = [
        'assigned_date' => 'date',
        'due_date' => 'date',
        'returned_date' => 'date',
    ];

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}