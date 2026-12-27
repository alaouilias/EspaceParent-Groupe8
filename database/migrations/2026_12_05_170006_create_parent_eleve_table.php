<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('parent_eleve', function (Blueprint $table) {
            $table->id('id_parent_eleve');
            $table->string('lien_parente');
            $table->unsignedBigInteger('id_parent');
            $table->unsignedBigInteger('id_eleve');

            $table->foreign('id_parent')
                  ->references('id_parent')
                  ->on('parent');

            $table->foreign('id_eleve')
                  ->references('id_eleve')
                  ->on('eleve');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parent_eleve');
    }
};