<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('affectation', function (Blueprint $table) {
            $table->id('id_affectation');
            $table->unsignedBigInteger('id_enseignant');
            $table->unsignedBigInteger('id_classe');
            $table->unsignedBigInteger('id_matiere');

            $table->foreign('id_enseignant')->references('id_enseignant')->on('enseignant');
            $table->foreign('id_classe')->references('id_classe')->on('classe');
            $table->foreign('id_matiere')->references('id_matiere')->on('matiere');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('affectation');
    }
};