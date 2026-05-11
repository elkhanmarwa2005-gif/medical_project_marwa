<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Remove 'admin' role from users table
        DB::table('users')->where('role', 'admin')->update(['role' => 'doctor']);

        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->change();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['patient', 'doctor'])->default('patient')->change();
        });

        // 2. Fix doctor_id in appointments table
        Schema::table('appointments', function (Blueprint $table) {
            // Drop old foreign key if it exists
            $table->dropForeign('appointments_medecin_id_foreign');
            
            // Make it NOT NULL
            $table->unsignedBigInteger('doctor_id')->nullable(false)->change();
            
            // Re-add foreign key with proper name and constraint
            $table->foreign('doctor_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropForeign(['doctor_id']);
            $table->unsignedBigInteger('doctor_id')->nullable(true)->change();
            $table->foreign('doctor_id', 'appointments_medecin_id_foreign')->references('id')->on('users')->onDelete('set null');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->change();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['patient', 'doctor', 'admin'])->default('patient')->change();
        });
    }
};
