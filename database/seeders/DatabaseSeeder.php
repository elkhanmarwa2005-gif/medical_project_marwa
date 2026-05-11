<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // --- Admin / Médecins ---
        User::create([
            'name'              => 'Dr. Admin',
            'email'             => 'admin@cabinet.com',
            'password'          => Hash::make('password'),
            'role'              => 'doctor',
            'specialite'        => 'Médecine Générale',
            'email_verified_at' => now(),
        ]);

        User::create([
            'name'              => 'Patient Test',
            'email'             => 'patient@cabinet.com',
            'password'          => Hash::make('password'),
            'role'              => 'patient',
            'email_verified_at' => now(),
        ]);

        // 3 médecins supplémentaires
        User::factory()->count(3)->create(['role' => 'doctor']);

        // 7 patients
        User::factory()->count(7)->create(['role' => 'patient']);

        // --- Services ---
        $services = [
            ['nom' => 'Cardiologie',    'icone' => 'fa-heart',          'description' => 'Maladies du cœur et des vaisseaux'],
            ['nom' => 'Dentaire',       'icone' => 'fa-tooth',          'description' => 'Soins dentaires et bucco-dentaires'],
            ['nom' => 'Pédiatrie',      'icone' => 'fa-baby',           'description' => 'Médecine des enfants'],
            ['nom' => 'Dermatologie',   'icone' => 'fa-hand-sparkles',  'description' => 'Maladies de la peau'],
            ['nom' => 'Ophtalmologie',  'icone' => 'fa-eye',            'description' => 'Maladies des yeux'],
            ['nom' => 'Radiologie',     'icone' => 'fa-x-ray',          'description' => 'Imagerie médicale'],
        ];

        foreach ($services as $s) {
            Service::create($s);
        }

        // --- 20 Rendez-vous ---
        Appointment::factory()->count(20)->create();
    }
}