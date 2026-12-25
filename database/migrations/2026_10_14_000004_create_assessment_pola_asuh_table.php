<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assessment_pola_asuh', function (Blueprint $table) {
            $table->increments('id_assessment');
            $table->unsignedInteger('id_user');
            $table->dateTime('tanggal_assessment')->useCurrent();
            $table->decimal('skor_autoritatif', 4, 2)->nullable();
            $table->decimal('skor_otoriter', 4, 2)->nullable();
            $table->decimal('skor_permisif', 4, 2)->nullable();
            $table->enum('gaya_dominan', ['autoritatif', 'otoriter', 'permisif'])->nullable();
            $table->text('keterangan')->nullable();

            $table->foreign('id_user')->references('id_user')->on('users')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assessment_pola_asuh');
    }
};
