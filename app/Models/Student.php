<?php

namespace App\Models;

class Student extends BaseModel
{
    protected $fillable = [
        'name',
        'email',
        'student_id',
        'phone',
    ];

    public function assignments()
    {
        return $this->hasMany(BookAssignment::class);
    }
}