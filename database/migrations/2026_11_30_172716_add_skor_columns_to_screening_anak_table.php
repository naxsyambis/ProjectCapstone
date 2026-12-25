<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('screening_anak', function (Blueprint $table) {
            if (!Schema::hasColumn('screening_anak', 'skor_bpsc_irritability')) {
                $table->unsignedTinyInteger('skor_bpsc_irritability')->nullable()->after('status_risiko');
            }
            if (!Schema::hasColumn('screening_anak', 'skor_bpsc_difficulty_routines')) {
                $table->unsignedTinyInteger('skor_bpsc_difficulty_routines')->nullable()->after('skor_bpsc_irritability');
            }
            if (!Schema::hasColumn('screening_anak', 'skor_bpsc_inflexibility')) {
                $table->unsignedTinyInteger('skor_bpsc_inflexibility')->nullable()->after('skor_bpsc_difficulty_routines');
            }
            if (!Schema::hasColumn('screening_anak', 'skor_ppsc_total')) {
                $table->unsignedTinyInteger('skor_ppsc_total')->nullable()->after('skor_bpsc_inflexibility');
            }
            if (!Schema::hasColumn('screening_anak', 'catatan_klinis')) {
                $table->text('catatan_klinis')->nullable()->after('rekomendasi');
            }
        });
    }

    public function down(): void
    {
        Schema::table('screening_anak', function (Blueprint $table) {
            $table->dropColumn([
                'skor_bpsc_irritability',
                'skor_bpsc_difficulty_routines',
                'skor_bpsc_inflexibility',
                'skor_ppsc_total',
                'catatan_klinis',
            ]);
        });
    }
};