<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('enseignant', function (Blueprint $table) {
            $table->id('id_enseignant');
            $table->string('nom');
            $table->string('prenom');
            $table->string('email')->unique();
            $table->string('specialite');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('enseignant');
    }
};