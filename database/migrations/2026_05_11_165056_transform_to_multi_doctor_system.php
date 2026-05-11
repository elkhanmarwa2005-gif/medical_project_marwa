<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Update roles in users table
        // First, change the column to string temporarily to allow updating values
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->change();
        });

        // Update 'medecin' to 'doctor'
        DB::table('users')->where('role', 'medecin')->update(['role' => 'doctor']);

        // Now set the enum with new values
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['patient', 'doctor', 'admin'])->default('patient')->change();
        });

        // 2. Rename medecin_id to doctor_id in appointments table
        Schema::table('appointments', function (Blueprint $table) {
            $table->renameColumn('medecin_id', 'doctor_id');
        });
    }

    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->renameColumn('doctor_id', 'medecin_id');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->change();
        });

        DB::table('users')->where('role', 'doctor')->update(['role' => 'medecin']);

        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['patient', 'medecin'])->default('patient')->change();
        });
    }
};
