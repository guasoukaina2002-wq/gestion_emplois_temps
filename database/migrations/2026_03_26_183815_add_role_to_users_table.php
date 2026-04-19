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
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'formateur', 'stagiaire'])->default('stagiaire')->after('email');
            $table->unsignedBigInteger('formateur_id')->nullable()->after('role');
            $table->unsignedBigInteger('groupe_id')->nullable()->after('formateur_id');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'formateur_id', 'groupe_id']);
        });
    }
};
