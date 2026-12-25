<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('parenting_mission', function (Blueprint $table) {
            $table->increments('id_misi');
            $table->unsignedInteger('id_materi');
            $table->string('judul_misi', 255);
            $table->text('deskripsi')->nullable();
            $table->unsignedSmallInteger('poin')->default(10);
            $table->unsignedSmallInteger('tenggat_hari')->default(1);
            $table->string('badge_reward', 100)->nullable();
            $table->unsignedSmallInteger('usia_min_bulan')->default(0);
            $table->unsignedSmallInteger('usia_maks_bulan')->default(65);
            $table->string('sumber_aktivitas', 200)->nullable();
            $table->dateTime('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->foreign('id_materi')->references('id_materi')->on('materi')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parenting_mission');
    }
};
