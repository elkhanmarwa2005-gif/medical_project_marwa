<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Appointment;
use App\Models\User;
use App\Models\Service;
use Carbon\Carbon;

class FixDashboardDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Ensure we have patients
        $patients = User::where('role', 'patient')->get();
        if ($patients->isEmpty()) {
            for ($i = 1; $i <= 5; $i++) {
                User::create([
                    'name' => "Patient Test $i",
                    'email' => "patient.test$i@example.com",
                    'password' => bcrypt('password'),
                    'role' => 'patient'
                ]);
            }
            $patients = User::where('role', 'patient')->get();
        }

        $doctor = User::where('role', 'medecin')->first();
        $service = Service::first() ?? Service::create(['nom' => 'Général', 'description' => 'Général']);

        // 2. Clear current appointments to avoid clutter (Optional but good for validation)
        // Appointment::truncate(); 

        // 3. Generate 20 appointments between 08/05/2026 and 15/05/2026
        $startDate = Carbon::create(2026, 5, 8);
        $endDate = Carbon::create(2026, 5, 15);
        
        $statuses = ['pending', 'accepted', 'completed'];

        for ($i = 0; $i < 20; $i++) {
            // Random date within range
            $randomDays = rand(0, $startDate->diffInDays($endDate));
            $date = (clone $startDate)->addDays($randomDays)->addHours(rand(8, 17))->addMinutes(rand(0, 59));

            Appointment::create([
                'user_id' => $patients->random()->id,
                'medecin_id' => $doctor->id,
                'service_id' => $service->id,
                'date_rdv' => $date,
                'statut' => $statuses[array_rand($statuses)],
                'motif' => 'Consultation de suivi ' . ($i + 1),
            ]);
        }
    }
}
