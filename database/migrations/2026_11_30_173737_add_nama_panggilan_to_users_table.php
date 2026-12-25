<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'nama_panggilan')) {
                $table->string('nama_panggilan', 50)->nullable()->after('nama_lengkap');
            }
            if (!Schema::hasColumn('users', 'usia_orang_tua')) {
                $table->unsignedTinyInteger('usia_orang_tua')->nullable()->after('nomor_hp');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['nama_panggilan']);
        });
    }
};