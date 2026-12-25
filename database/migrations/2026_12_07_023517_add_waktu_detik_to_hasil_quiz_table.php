<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('hasil_quiz', 'waktu_detik')) {
            Schema::table('hasil_quiz', function (Blueprint $table) {
                $table->unsignedInteger('waktu_detik')->nullable()->after('tanggal_mengerjakan');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('hasil_quiz', 'waktu_detik')) {
            Schema::table('hasil_quiz', function (Blueprint $table) {
                $table->dropColumn('waktu_detik');
            });
        }
    }
};