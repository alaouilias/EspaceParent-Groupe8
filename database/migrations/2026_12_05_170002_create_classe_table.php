<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('classe', function (Blueprint $table) {
            $table->id('id_classe');
            $table->string('nom_classe');
            $table->string('niveau');
            $table->string('annee_scolaire');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('classe');
    }
};