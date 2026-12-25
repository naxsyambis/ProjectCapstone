<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pertanyaan_screening', function (Blueprint $table) {
            $table->increments('id_pertanyaan_screening');
            $table->enum('instrumen', ['BPSC', 'PPSC']);
            $table->unsignedSmallInteger('nomor_item');
            $table->string('subscale', 60);
            $table->text('teks_pertanyaan');
            $table->dateTime('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->unique(['instrumen', 'nomor_item']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pertanyaan_screening');
    }
};
