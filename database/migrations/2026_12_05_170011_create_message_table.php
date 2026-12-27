<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('message', function (Blueprint $table) {
            $table->id('id_message');
            $table->string('sujet');
            $table->text('contenu');
            $table->dateTime('date_envoi');
            $table->unsignedBigInteger('id_parent');
            $table->unsignedBigInteger('id_enseignant');

            $table->foreign('id_parent')
                  ->references('id_parent')
                  ->on('parent');

            $table->foreign('id_enseignant')
                  ->references('id_enseignant')
                  ->on('enseignant');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('message');
    }
};