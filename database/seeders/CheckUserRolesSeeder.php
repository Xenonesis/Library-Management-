<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Librarian;
use App\Enums\UserRole;

class CheckUserRolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $users = Librarian::all();
        
        $this->command->info("Current users and their roles:");
        $this->command->info("================================");
        
        foreach ($users as $user) {
            $this->command->info("ID: {$user->id}");
            $this->command->info("Name: {$user->name}");
            $this->command->info("Email: {$user->email}");
            $this->command->info("Role (raw): " . ($user->getRawOriginal('role') ?? 'NULL'));
            $this->command->info("Role (casted): " . ($user->role?->value ?? 'NULL'));
            $this->command->info("Is Active: " . ($user->is_active ? 'Yes' : 'No'));
            $this->command->info("---");
        }
    }
}