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
        // First, update any existing 'completed' appointments to 'accepted'
        DB::table('appointments')->where('statut', 'completed')->update(['statut' => 'accepted']);

        // Then update the enum definition
        DB::statement("ALTER TABLE appointments MODIFY COLUMN statut ENUM('pending', 'accepted', 'rejected', 'cancelled_by_patient') DEFAULT 'pending'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE appointments MODIFY COLUMN statut ENUM('pending', 'accepted', 'rejected', 'cancelled_by_patient', 'completed') DEFAULT 'pending'");
    }
};
