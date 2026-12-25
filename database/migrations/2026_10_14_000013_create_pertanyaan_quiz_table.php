<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pertanyaan_quiz', function (Blueprint $table) {
            $table->increments('id_pertanyaan_quiz');
            $table->unsignedInteger('id_quiz');
            $table->text('teks_pertanyaan');
            $table->string('pilihan_a', 500);
            $table->string('pilihan_b', 500);
            $table->string('pilihan_c', 500)->nullable();
            $table->string('pilihan_d', 500)->nullable();
            $table->enum('kunci_jawaban', ['a', 'b', 'c', 'd']);
            $table->unsignedSmallInteger('urutan')->default(1);
            $table->dateTime('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->foreign('id_quiz')->references('id_quiz')->on('quiz')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pertanyaan_quiz');
    }
};
