<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration pour créer la table appointments (rendez-vous)
 */
return new class extends Migration
{
    /**
     * Exécuter la migration
     */
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('availability_id')->constrained()->onDelete('cascade');
            $table->time('start_time');
            $table->time('end_time');
            $table->enum('status', ['confirmé', 'annulé', 'terminé'])->default('confirmé');
            $table->text('notes')->nullable();
            $table->timestamps();

            // Index pour améliorer les performances
            $table->index(['user_id', 'status']);
            $table->index('availability_id');
            $table->index('status');
        });
    }

    /**
     * Annuler la migration
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
