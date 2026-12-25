<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('screening_anak', function (Blueprint $table) {
            $table->increments('id_screening');
            $table->unsignedInteger('id_anak');
            $table->enum('instrumen_digunakan', ['BPSC', 'PPSC']);
            $table->unsignedSmallInteger('usia_anak_saat_screening');
            $table->dateTime('tanggal_screening')->useCurrent();
            $table->enum('status_risiko', ['aman', 'at_risk']);
            $table->text('rekomendasi')->nullable();

            $table->foreign('id_anak')->references('id_anak')->on('anak')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('screening_anak');
    }
};
