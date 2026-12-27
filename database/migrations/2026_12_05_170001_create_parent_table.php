<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('parent', function (Blueprint $table) {
            $table->id('id_parent');
            $table->string('nom');
            $table->string('prenom');
            $table->string('email')->unique();
            $table->string('telephone');
            $table->string('mot_de_passe');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parent');
    }
};