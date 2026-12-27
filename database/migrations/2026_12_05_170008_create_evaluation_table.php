<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evaluation', function (Blueprint $table) {
            $table->id('id_evaluation');
            $table->string('titre');
            $table->date('date_evaluation');
            $table->decimal('bareme', 5, 2);
            $table->unsignedBigInteger('id_affectation');

            $table->foreign('id_affectation')
                  ->references('id_affectation')
                  ->on('affectation');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evaluation');
    }
};