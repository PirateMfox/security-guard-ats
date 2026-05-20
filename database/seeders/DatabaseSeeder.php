<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash; // DUGANG: Import para sa secure nga password hashing

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. DEFAULT ADMIN ACCOUNT
        User::create([
            'name' => 'System Admin',
            'email' => 'admin@agency.com',
            'password' => Hash::make('admin123'), // Ang default password sini: admin123
            'role' => 'admin',                     // Ginasiguro nga 'admin' ang role
        ]);

        // 2. DEFAULT HR ACCOUNT
        User::create([
            'name' => 'HR Manager',
            'email' => 'hr@agency.com',
            'password' => Hash::make('hr123'),    // Ang default password sini: hr123
            'role' => 'hr',                       // Ginasiguro nga 'hr' ang role
        ]);

        // 3. DEFAULT APPLICANT (Para sa testing mo kaina)
        User::create([
            'name' => 'Test Applicant',
            'email' => 'applicant@example.com',
            'password' => Hash::make('password'),  // Ang default password sini: password
            'role' => 'applicant',
        ]);
    }
}