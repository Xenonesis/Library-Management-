<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Librarian;
use App\Enums\UserRole;
use Illuminate\Support\Facades\Hash;

class RoleBasedUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Create Admin user
        Librarian::updateOrCreate(
            ['email' => 'admin@library.com'],
            [
                'name' => 'Admin User',
                'email' => 'admin@library.com',
                'password' => Hash::make('admin123'),
                'role' => UserRole::ADMIN,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        // Create Librarian user
        Librarian::updateOrCreate(
            ['email' => 'librarian@library.com'],
            [
                'name' => 'John Librarian',
                'email' => 'librarian@library.com',
                'password' => Hash::make('librarian123'),
                'role' => UserRole::LIBRARIAN,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        // Create Student user
        Librarian::updateOrCreate(
            ['email' => 'student@library.com'],
            [
                'name' => 'Jane Student',
                'email' => 'student@library.com',
                'password' => Hash::make('student123'),
                'role' => UserRole::STUDENT,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        // Create Staff user
        Librarian::updateOrCreate(
            ['email' => 'staff@library.com'],
            [
                'name' => 'Bob Staff',
                'email' => 'staff@library.com',
                'password' => Hash::make('staff123'),
                'role' => UserRole::STAFF,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        // Update existing users without roles to be LIBRARIAN by default
        Librarian::whereNull('role')->update([
            'role' => UserRole::LIBRARIAN,
            'is_active' => true,
        ]);

        $this->command->info('Role-based users created successfully!');
        $this->command->info('Admin: admin@library.com / admin123');
        $this->command->info('Librarian: librarian@library.com / librarian123');
        $this->command->info('Student: student@library.com / student123');
        $this->command->info('Staff: staff@library.com / staff123');
    }
}