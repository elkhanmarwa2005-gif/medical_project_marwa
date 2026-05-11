<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Service;
use App\Models\Appointment;
use App\Models\Availability;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class MultiDoctorSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Cleanup
        DB::table('appointments')->delete();
        DB::table('availabilities')->delete();
        User::whereIn('role', ['doctor', 'patient'])->delete();

        // 2. Create Services if they don't exist
        $services = [
            ['nom' => 'Cardiologie', 'description' => 'Soins du cœur'],
            ['nom' => 'Dentaire', 'description' => 'Soins dentaires'],
            ['nom' => 'Pédiatrie', 'description' => 'Soins des enfants'],
            ['nom' => 'Généraliste', 'description' => 'Médecine générale'],
        ];

        foreach ($services as $s) {
            Service::firstOrCreate(['nom' => $s['nom']], $s);
        }

        $serviceIds = Service::pluck('id')->toArray();

        // 3. Create Doctors
        $doctors = [
            [
                'name' => 'Dr. Ahmed Benani',
                'email' => 'ahmed@doctor.com',
                'password' => Hash::make('password'),
                'role' => 'doctor',
                'specialite' => 'Cardiologue',
                'service_id' => $serviceIds[0],
            ],
            [
                'name' => 'Dr. Sara Mansouri',
                'email' => 'sara@doctor.com',
                'password' => Hash::make('password'),
                'role' => 'doctor',
                'specialite' => 'Dentiste',
                'service_id' => $serviceIds[1],
            ],
            [
                'name' => 'Dr. Yassine Tazi',
                'email' => 'yassine@doctor.com',
                'password' => Hash::make('password'),
                'role' => 'doctor',
                'specialite' => 'Pédiatre',
                'service_id' => $serviceIds[2],
            ],
        ];

        foreach ($doctors as $d) {
            $user = User::create($d);
            
            // Create Availabilities for each doctor
            $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday'];
            foreach ($days as $day) {
                Availability::create([
                    'user_id' => $user->id,
                    'day_of_week' => $day,
                    'start_time' => '09:00',
                    'end_time' => '17:00',
                    'is_available' => true,
                ]);
            }
        }

        // 4. Create Patients
        $patients = User::factory()->count(10)->create(['role' => 'patient']);

        // 5. Create Appointments for each doctor
        $allDoctors = User::where('role', 'doctor')->get();
        
        foreach ($allDoctors as $doctor) {
            foreach ($patients->random(3) as $patient) {
                Appointment::create([
                    'user_id' => $patient->id,
                    'doctor_id' => $doctor->id,
                    'service_id' => $doctor->service_id ?? $serviceIds[3],
                    'date_rdv' => now()->addDays(rand(1, 10))->setHour(rand(9, 16))->setMinute(0),
                    'statut' => 'pending',
                    'motif' => 'Consultation de routine',
                ]);
            }
        }
    }
}
