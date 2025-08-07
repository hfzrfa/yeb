<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Admin User
        \App\Models\User::create([
            'name' => 'Administrator',
            'email' => 'admin@company.com',
            'password' => bcrypt('admin123'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        // Create HR Manager
        \App\Models\User::create([
            'name' => 'HR Manager',
            'email' => 'hr@company.com',
            'password' => bcrypt('hr123'),
            'role' => 'hr',
            'is_active' => true,
        ]);

        // Create Regular User
        \App\Models\User::create([
            'name' => 'Regular User',
            'email' => 'user@company.com',
            'password' => bcrypt('user123'),
            'role' => 'user',
            'is_active' => true,
        ]);
    }
}
