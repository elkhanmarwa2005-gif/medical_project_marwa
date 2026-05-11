<?php

namespace Database\Factories;

use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class AppointmentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id'    => User::where('role', 'patient')->inRandomOrder()->first()?->id ?? User::factory()->create(['role' => 'patient'])->id,
            'doctor_id' => User::where('role', 'doctor')->inRandomOrder()->first()?->id ?? User::factory()->doctor()->create()->id,
            'service_id' => Service::inRandomOrder()->first()?->id ?? 1,
            'date_rdv'   => fake()->dateTimeBetween('now', '+2 months'),
            'statut'     => fake()->randomElement(['pending', 'accepted', 'rejected', 'completed']),
            'motif'      => fake()->sentence(),
            'notes'      => fake()->optional()->sentence(),
        ];
    }
}