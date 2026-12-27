<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('emploi_temps', function (Blueprint $table) {
            $table->id('id_seance');
            $table->string('jour_semaine');
            $table->time('heure_debut');
            $table->time('heure_fin');
            $table->string('salle');
            $table->unsignedBigInteger('id_affectation');

            $table->foreign('id_affectation')
                  ->references('id_affectation')
                  ->on('affectation');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('emploi_temps');
    }
};