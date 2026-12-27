<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('note', function (Blueprint $table) {
            $table->id('id_note');
            $table->decimal('valeur', 5, 2);
            $table->unsignedBigInteger('id_eleve');
            $table->unsignedBigInteger('id_evaluation');

            $table->foreign('id_eleve')
                  ->references('id_eleve')
                  ->on('eleve');

            $table->foreign('id_evaluation')
                  ->references('id_evaluation')
                  ->on('evaluation');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('note');
    }
};