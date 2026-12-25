<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rekomendasi_materi', function (Blueprint $table) {
            $table->increments('id_rekomendasi');
            $table->unsignedInteger('id_user');
            $table->unsignedInteger('id_assessment')->nullable();
            $table->unsignedInteger('id_screening')->nullable();
            $table->string('kategori_target', 100)->default('umum');
            $table->dateTime('tanggal_dibuat')->useCurrent();

            $table->foreign('id_user')->references('id_user')->on('users')->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('id_assessment')->references('id_assessment')->on('assessment_pola_asuh')->onDelete('set null')->onUpdate('cascade');
            $table->foreign('id_screening')->references('id_screening')->on('screening_anak')->onDelete('set null')->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rekomendasi_materi');
    }
};
