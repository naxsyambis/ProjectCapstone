<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pertanyaan_assessment', function (Blueprint $table) {
            $table->increments('id_pertanyaan_assessment');
            $table->unsignedSmallInteger('nomor_item')->unique();
            $table->text('teks_pertanyaan');
            $table->enum('gaya_asuh', ['autoritatif', 'otoriter', 'permisif']);
            $table->enum('dimensi', [
                'support_afeksi',
                'regulasi',
                'otonomi',
                'koersi_fisik',
                'hostilitas_verbal',
                'hukuman',
                'indulgensi'
            ]);
            $table->dateTime('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pertanyaan_assessment');
    }
};
