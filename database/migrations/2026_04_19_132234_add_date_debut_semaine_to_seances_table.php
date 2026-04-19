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
        Schema::table('seances', function (Blueprint $table) {
            $table->dropForeign(['groupe_id']);
            $table->dropForeign(['formateur_id']);
            $table->dropForeign(['salle_id']);
        });

        Schema::table('seances', function (Blueprint $table) {
            $table->dropUnique('unique_groupe_creneau');
            $table->dropUnique('unique_formateur_creneau');
            $table->dropUnique('unique_salle_creneau');

            $table->date('date_debut_semaine')->nullable()->after('salle_id');
        });

        // Set default date for existing records
        DB::table('seances')->update(['date_debut_semaine' => now()->startOfWeek()->toDateString()]);

        Schema::table('seances', function (Blueprint $table) {
            $table->foreign('groupe_id')->references('id')->on('groupes')->onDelete('cascade');
            $table->foreign('formateur_id')->references('id')->on('formateurs')->onDelete('cascade');
            $table->foreign('salle_id')->references('id')->on('salles')->onDelete('cascade');

            $table->unique(['groupe_id', 'date_debut_semaine', 'jour', 'creneau'], 'unique_groupe_creneau_date');
            $table->unique(['formateur_id', 'date_debut_semaine', 'jour', 'creneau'], 'unique_formateur_creneau_date');
            $table->unique(['salle_id', 'date_debut_semaine', 'jour', 'creneau'], 'unique_salle_creneau_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('seances', function (Blueprint $table) {
            $table->dropForeign(['groupe_id']);
            $table->dropForeign(['formateur_id']);
            $table->dropForeign(['salle_id']);
        });

        Schema::table('seances', function (Blueprint $table) {
            $table->dropUnique('unique_groupe_creneau_date');
            $table->dropUnique('unique_formateur_creneau_date');
            $table->dropUnique('unique_salle_creneau_date');

            $table->dropColumn('date_debut_semaine');

            $table->unique(['groupe_id', 'jour', 'creneau'], 'unique_groupe_creneau');
            $table->unique(['formateur_id', 'jour', 'creneau'], 'unique_formateur_creneau');
            $table->unique(['salle_id', 'jour', 'creneau'], 'unique_salle_creneau');
        });

        Schema::table('seances', function (Blueprint $table) {
            $table->foreign('groupe_id')->references('id')->on('groupes')->onDelete('cascade');
            $table->foreign('formateur_id')->references('id')->on('formateurs')->onDelete('cascade');
            $table->foreign('salle_id')->references('id')->on('salles')->onDelete('cascade');
        });
    }
};
