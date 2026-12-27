<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('annonce', function (Blueprint $table) {
            $table->id('id_annonce');
            $table->string('titre');
            $table->text('contenu');
            $table->date('date_publication');
            $table->unsignedBigInteger('id_classe');

            $table->foreign('id_classe')
                  ->references('id_classe')
                  ->on('classe');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('annonce');
    }
};