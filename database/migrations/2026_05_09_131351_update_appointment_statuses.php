<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->string('statut', 50)->change();
        });

        DB::table('appointments')->where('statut', 'en_attente')->update(['statut' => 'pending']);
        DB::table('appointments')->where('statut', 'confirme')->update(['statut' => 'accepted']);
        DB::table('appointments')->where('statut', 'annule')->update(['statut' => 'cancelled_by_patient']);
        DB::table('appointments')->where('statut', 'termine')->update(['statut' => 'completed']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('appointments')->where('statut', 'pending')->update(['statut' => 'en_attente']);
        DB::table('appointments')->where('statut', 'accepted')->update(['statut' => 'confirme']);
        DB::table('appointments')->where('statut', 'cancelled_by_patient')->update(['statut' => 'annule']);
        DB::table('appointments')->where('statut', 'completed')->update(['statut' => 'termine']);
    }
};
