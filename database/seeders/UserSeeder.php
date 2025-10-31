<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Admin Sistem',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'Admin',
        ]);

        // Dosen
        User::create([
            'name' => 'Dosen Peneliti',
            'email' => 'dosen@example.com',
            'password' => Hash::make('password'),
            'role' => 'Dosen',
        ]);

        // Reviewer
        User::create([
            'name' => 'Reviewer Penelitian',
            'email' => 'reviewer@example.com',
            'password' => Hash::make('password'),
            'role' => 'Reviewer',
        ]);
    }
}
