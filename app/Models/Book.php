<?php

namespace App\Models;

class Book extends BaseModel
{
    protected $fillable = [
        'title',
        'author',
        'isbn',
        'published_year',
        'available_copies',
        'total_copies',
    ];

    public function assignments()
    {
        return $this->hasMany(BookAssignment::class);
    }
}