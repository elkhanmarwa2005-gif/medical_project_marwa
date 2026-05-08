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
            'user_id'    => User::where('role', 'patient')->inRandomOrder()->first()?->id ?? User::factory()->create()->id,
            'medecin_id' => User::where('role', 'medecin')->inRandomOrder()->first()?->id,
            'service_id' => Service::inRandomOrder()->first()?->id ?? 1,
            'date_rdv'   => fake()->dateTimeBetween('now', '+2 months'),
            'statut'     => fake()->randomElement(['en_attente', 'confirme', 'annule', 'termine']),
            'motif'      => fake()->sentence(),
            'notes'      => fake()->optional()->sentence(),
        ];
    }
}