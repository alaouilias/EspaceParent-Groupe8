<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('absence', function (Blueprint $table) {
            $table->id('id_absence');
            $table->date('date_absence');
            $table->string('motif')->nullable();
            $table->boolean('justifiee')->default(false);
            $table->unsignedBigInteger('id_eleve');

            $table->foreign('id_eleve')
                  ->references('id_eleve')
                  ->on('eleve');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('absence');
    }
};