<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jawaban_assessment', function (Blueprint $table) {
            $table->increments('id_jawaban');
            $table->unsignedInteger('id_assessment');
            $table->unsignedInteger('id_pertanyaan_assessment');
            $table->tinyInteger('skor_item');

            $table->foreign('id_assessment')->references('id_assessment')->on('assessment_pola_asuh')->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('id_pertanyaan_assessment')->references('id_pertanyaan_assessment')->on('pertanyaan_assessment')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jawaban_assessment');
    }
};
