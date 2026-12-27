<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('eleve', function (Blueprint $table) {
            $table->id('id_eleve');
            $table->string('nom');
            $table->string('prenom');
            $table->date('date_naissance');
            $table->unsignedBigInteger('id_classe');

            $table->foreign('id_classe')
                  ->references('id_classe')
                  ->on('classe');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('eleve');
    }
};