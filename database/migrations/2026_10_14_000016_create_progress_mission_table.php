<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('progress_mission', function (Blueprint $table) {
            $table->increments('id_progress_mission');
            $table->unsignedInteger('id_anak');
            $table->unsignedInteger('id_misi');
            $table->dateTime('tanggal_mulai')->useCurrent();
            $table->dateTime('tanggal_selesai')->nullable();
            $table->text('catatan')->nullable();

            $table->unique(['id_anak', 'id_misi']);
            $table->foreign('id_anak')->references('id_anak')->on('anak')->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('id_misi')->references('id_misi')->on('parenting_mission')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('progress_mission');
    }
};
