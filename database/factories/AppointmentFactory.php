<?php

namespace Database\Factories;

use App\Models\Appointment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Carbon\Carbon;

class AppointmentFactory extends Factory
{
    protected $model = Appointment::class;

    public function definition(): array
    {
        // Generate a random start date between 1 month ago and 1 month from now
        $start = fake()->dateTimeBetween('-1 month', '+1 month');
        
        // Add a random duration (e.g., 30, 60, or 90 minutes) to get the end time
        $end = Carbon::parse($start)->addMinutes(fake()->randomElement([30, 60, 90]));

        return [
            // If an appointment is created without a user ID, generate a new user automatically
            'user_id' => User::factory(),
            'start_time' => $start,
            'end_time' => $end,
            'status' => fake()->randomElement(['confirmed', 'completed', 'overdue']),
        ];
    }
}