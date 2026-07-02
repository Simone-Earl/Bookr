<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Appointment;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create a primary test account for yourself WITH admin rights
        $testUser = User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'is_admin' => true, // <--- ADD THIS LINE
        ]);

        // Give your test account 5 random appointments
        Appointment::factory(5)->create([
            'user_id' => $testUser->id,
        ]);

        // 2. Generate 10 random regular users
        User::factory(10)->create()->each(function ($user) {
            // For EVERY user created, generate between 2 and 6 appointments
            Appointment::factory(rand(2, 6))->create([
                'user_id' => $user->id,
            ]);
        });
    }
}