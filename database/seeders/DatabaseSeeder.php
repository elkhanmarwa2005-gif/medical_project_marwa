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
        // --- Services ---
        $services = [
            ['nom' => 'Cardiologie',    'nom_key' => 'cardiology',      'icone' => 'fa-heart',          'description' => 'Maladies du cœur et des vaisseaux'],
            ['nom' => 'Dentaire',       'nom_key' => 'dental',          'icone' => 'fa-tooth',          'description' => 'Soins dentaires et bucco-dentaires'],
            ['nom' => 'Pédiatrie',      'nom_key' => 'pediatrics',      'icone' => 'fa-baby',           'description' => 'Médecine des enfants'],
            ['nom' => 'Dermatologie',   'nom_key' => 'dermatology',     'icone' => 'fa-hand-sparkles',  'description' => 'Maladies de la peau'],
            ['nom' => 'Ophtalmologie',  'nom_key' => 'ophthalmology',    'icone' => 'fa-eye',            'description' => 'Maladies des yeux'],
            ['nom' => 'Radiologie',     'nom_key' => 'radiology',       'icone' => 'fa-x-ray',          'description' => 'Imagerie médicale'],
            ['nom' => 'Médecine Générale','nom_key' => 'general_medicine','icone' => 'fa-stethoscope',    'description' => 'Soins de santé généraux'],
        ];

        $serviceModels = [];
        foreach ($services as $s) {
            $serviceModels[$s['nom_key']] = Service::create($s);
        }

        // --- Admin / Médecins ---
        User::create([
            'name'              => 'Dr. Admin',
            'email'             => 'admin@cabinet.com',
            'password'          => Hash::make('password'),
            'role'              => 'doctor',
            'service_id'        => $serviceModels['general_medicine']->id,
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
        foreach(['cardiology', 'dental', 'pediatrics'] as $key) {
            User::factory()->create([
                'role' => 'doctor',
                'service_id' => $serviceModels[$key]->id,
                'specialite' => $services[array_search($key, array_column($services, 'nom_key'))]['nom']
            ]);
        }

        // 7 patients
        User::factory()->count(7)->create(['role' => 'patient']);

        // --- 20 Rendez-vous ---
        Appointment::factory()->count(20)->create();
    }
}