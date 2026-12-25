<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hasil_quiz', function (Blueprint $table) {
            $table->increments('id_hasil');
            $table->unsignedInteger('id_user');
            $table->unsignedInteger('id_quiz');
            $table->decimal('skor', 5, 2);
            $table->boolean('status_lulus');
            $table->unsignedSmallInteger('waktu_pengerjaan_detik')->nullable();
            $table->dateTime('tanggal_mengerjakan')->useCurrent();

            $table->foreign('id_user')->references('id_user')->on('users')->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('id_quiz')->references('id_quiz')->on('quiz')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hasil_quiz');
    }
};
