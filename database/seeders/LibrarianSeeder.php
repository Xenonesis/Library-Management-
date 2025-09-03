<?php

namespace Database\Seeders;

use App\Models\Librarian;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class LibrarianSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Librarian::firstOrCreate(
            ['email' => 'librarian@example.com'],
            [
                'name' => 'Admin Librarian',
                'password' => Hash::make('password123'),
            ]
        );
    }
}