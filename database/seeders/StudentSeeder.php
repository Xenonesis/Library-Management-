<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Student;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $students = [
            [
                'name' => 'Alice Johnson',
                'email' => 'alice.johnson@university.edu',
                'student_id' => 'STU001',
                'phone' => '555-0101',
            ],
            [
                'name' => 'Bob Smith',
                'email' => 'bob.smith@university.edu',
                'student_id' => 'STU002',
                'phone' => '555-0102',
            ],
            [
                'name' => 'Carol Brown',
                'email' => 'carol.brown@university.edu',
                'student_id' => 'STU003',
                'phone' => '555-0103',
            ],
            [
                'name' => 'David Wilson',
                'email' => 'david.wilson@university.edu',
                'student_id' => 'STU004',
                'phone' => '555-0104',
            ],
            [
                'name' => 'Emily Davis',
                'email' => 'emily.davis@university.edu',
                'student_id' => 'STU005',
                'phone' => '555-0105',
            ],
            [
                'name' => 'Frank Miller',
                'email' => 'frank.miller@university.edu',
                'student_id' => 'STU006',
                'phone' => '555-0106',
            ],
            [
                'name' => 'Grace Lee',
                'email' => 'grace.lee@university.edu',
                'student_id' => 'STU007',
                'phone' => '555-0107',
            ],
            [
                'name' => 'Henry Taylor',
                'email' => 'henry.taylor@university.edu',
                'student_id' => 'STU008',
                'phone' => '555-0108',
            ],
        ];

        foreach ($students as $studentData) {
            Student::updateOrCreate(
                ['student_id' => $studentData['student_id']],
                $studentData
            );
        }

        $this->command->info('Students seeded successfully!');
    }
}
