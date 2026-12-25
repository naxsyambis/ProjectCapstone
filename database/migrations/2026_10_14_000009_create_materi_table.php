<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('materi', function (Blueprint $table) {
            $table->increments('id_materi');
            $table->string('judul', 255);
            $table->string('kategori_target', 100)->default('umum');
            $table->enum('tipe_konten', ['video', 'artikel', 'pdf', 'referensi']);
            $table->string('url_video', 500)->nullable();
            $table->text('isi_artikel')->nullable();
            $table->text('ringkasan')->nullable();
            $table->string('url_pdf', 500)->nullable();
            $table->text('referensi')->nullable();
            $table->unsignedSmallInteger('durasi_menit')->nullable();
            $table->dateTime('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('materi');
    }
};
