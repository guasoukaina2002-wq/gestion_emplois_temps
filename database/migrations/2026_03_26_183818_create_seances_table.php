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
        Schema::create('seances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('groupe_id')->constrained('groupes')->onDelete('cascade');
            $table->foreignId('formateur_id')->constrained('formateurs')->onDelete('cascade');
            $table->foreignId('salle_id')->constrained('salles')->onDelete('cascade');
            $table->enum('jour', ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi']);
            $table->tinyInteger('creneau'); // 1-4
            $table->time('heure_debut');
            $table->time('heure_fin');
            $table->timestamps();

            // Conflict prevention unique constraints
            $table->unique(['groupe_id', 'jour', 'creneau'], 'unique_groupe_creneau');
            $table->unique(['formateur_id', 'jour', 'creneau'], 'unique_formateur_creneau');
            $table->unique(['salle_id', 'jour', 'creneau'], 'unique_salle_creneau');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seances');
    }
};
