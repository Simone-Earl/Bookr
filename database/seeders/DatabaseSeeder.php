<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create your permanent Admin account
        User::factory()->create([
            'name' => 'Master Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'), // Set your desired password here
            'is_admin' => true,
        ]);

        // 2. (Optional) Create a dummy regular user to test with
        User::factory()->create([
            'name' => 'Regular User',
            'email' => 'user@example.com',
            'password' => Hash::make('password123'),
            'is_admin' => false,
        ]);
    }
}
