<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quiz', function (Blueprint $table) {
            $table->increments('id_quiz');
            $table->unsignedInteger('id_materi')->unique();
            $table->string('judul_quiz', 255);
            $table->text('deskripsi')->nullable();
            $table->unsignedSmallInteger('batas_waktu_menit')->nullable();
            $table->decimal('min_skor_lulus', 5, 2)->default(70.00);
            $table->dateTime('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->foreign('id_materi')->references('id_materi')->on('materi')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quiz');
    }
};
