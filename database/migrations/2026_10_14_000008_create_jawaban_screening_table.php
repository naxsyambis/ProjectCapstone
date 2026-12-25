<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jawaban_screening', function (Blueprint $table) {
            $table->increments('id_jawaban_screening');
            $table->unsignedInteger('id_screening');
            $table->unsignedInteger('id_pertanyaan_screening');
            $table->tinyInteger('skor_item');

            $table->foreign('id_screening')->references('id_screening')->on('screening_anak')->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('id_pertanyaan_screening')->references('id_pertanyaan_screening')->on('pertanyaan_screening')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jawaban_screening');
    }
};
