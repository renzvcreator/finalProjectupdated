<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Create default admin account
        \App\Models\User::create([
            'name' => 'Admin',
            'email' => 'admin@admin.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // Create default user account
        \App\Models\User::create([
            'name' => 'User',
            'email' => 'user@user.com',
            'password' => bcrypt('password'),
            'role' => 'user',
        ]);

        // Sample alumni record
        \App\Models\Alumni::create([
            'full_name' => 'Juan Dela Cruz',
            'course' => 'Computer Science',
            'year_graduated' => 2022,
            'email' => 'juan@example.com',
            'phone' => '09171234567',
        ]);
    }
}
