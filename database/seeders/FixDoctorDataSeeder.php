<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Service;
use App\Models\Availability;

class FixDoctorDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Ensure Services
        $cardio = Service::firstOrCreate(['nom' => 'Cardiologie'], ['description' => 'Spécialiste du coeur']);
        $general = Service::firstOrCreate(['nom' => 'Médecine Générale'], ['description' => 'Suivi général']);

        // 2. Assign Dr. Admin to Cardiologie
        $doctor = User::where('role', 'medecin')->first();
        if ($doctor) {
            $doctor->update(['service_id' => $cardio->id]);
            
            // 3. Ensure Availabilities for Dr. Admin
            $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday'];
            foreach ($days as $day) {
                Availability::updateOrCreate(
                    ['user_id' => $doctor->id, 'day_of_week' => $day],
                    ['is_available' => true, 'start_time' => '08:00', 'end_time' => '17:00']
                );
            }
        }

        print("Dr. Admin assigned to Cardiologie with full week availabilities.\n");
    }
}
