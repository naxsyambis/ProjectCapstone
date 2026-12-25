<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('progress_materi', function (Blueprint $table) {
            $table->increments('id_progress');
            $table->unsignedInteger('id_user');
            $table->unsignedInteger('id_materi');
            $table->unsignedTinyInteger('persentase')->default(0);
            $table->enum('status', ['belum_mulai', 'sedang_belajar', 'selesai'])->default('belum_mulai');
            $table->dateTime('tanggal_selesai')->nullable();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->unique(['id_user', 'id_materi']);
            $table->foreign('id_user')->references('id_user')->on('users')->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('id_materi')->references('id_materi')->on('materi')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('progress_materi');
    }
};
