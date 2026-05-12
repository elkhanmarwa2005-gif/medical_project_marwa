<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->string('nom_key')->nullable()->after('nom');
        });

        // Populate existing services with keys
        $mappings = [
            'Cardiologie'       => 'cardiology',
            'Dentaire'          => 'dental',
            'Pédiatrie'         => 'pediatrics',
            'Dermatologie'      => 'dermatology',
            'Ophtalmologie'     => 'ophthalmology',
            'Radiologie'        => 'radiology',
            'Médecine Générale' => 'general_medicine',
            'Généraliste'       => 'general_medicine',
        ];

        foreach ($mappings as $nom => $key) {
            DB::table('services')->where('nom', $nom)->update(['nom_key' => $key]);
        }
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn('nom_key');
        });
    }
};
