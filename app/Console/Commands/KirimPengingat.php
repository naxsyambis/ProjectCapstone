<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Notifications\PengingatNotification;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class KirimPengingat extends Command
{
    protected $signature = 'notifikasi:pengingat {topik : misi|belajar|screening|laporan}';

    protected $description = 'Kirim pengingat (email & di aplikasi) sesuai preferensi user';

    public function handle(): int
    {
        $topik = $this->argument('topik');

        if (!in_array($topik, ['misi', 'belajar', 'screening', 'laporan'], true)) {
            $this->error('Topik tidak dikenal. Pilih: misi, belajar, screening, laporan.');
            return self::FAILURE;
        }

        [$judul, $pesan, $path, $ids] = match ($topik) {
            'misi' => [
                'Pengingat Parenting Mission',
                'Masih ada misi yang belum selesai. Luangkan beberapa menit hari ini untuk menyelesaikannya bersama si kecil.',
                '/misi',
                DB::table('progress_mission')
                    ->join('anak', 'anak.id_anak', '=', 'progress_mission.id_anak')
                    ->whereNotNull('progress_mission.tanggal_mulai')
                    ->whereNull('progress_mission.tanggal_selesai')
                    ->distinct()
                    ->pluck('anak.id_user'),
            ],
            'belajar' => [
                'Lanjutkan Belajar Anda',
                'Anda punya materi yang belum selesai. Yuk lanjutkan learning path hari ini.',
                '/learning-path',
                DB::table('progress_materi')
                    ->where('status', 'sedang_belajar')
                    ->distinct()
                    ->pluck('id_user'),
            ],
            'screening' => [
                'Waktunya Screening Anak',
                'Sudah lebih dari 30 hari sejak screening terakhir si kecil. Pantau perkembangannya sekarang.',
                '/screening',
                DB::table('anak')
                    ->whereNotExists(function ($q) {
                        $q->select(DB::raw(1))
                            ->from('screening_anak')
                            ->whereColumn('screening_anak.id_anak', 'anak.id_anak')
                            ->where('tanggal_screening', '>=', now()->subDays(30));
                    })
                    ->distinct()
                    ->pluck('id_user'),
            ],
            'laporan' => [
                'Laporan Perkembangan Mingguan',
                'Ringkasan perkembangan si kecil minggu ini sudah siap dilihat.',
                '/laporan',
                DB::table('anak')->distinct()->pluck('id_user'),
            ],
        };

        $diproses = 0;

        User::where('role', 'orang_tua')
            ->whereIn('id_user', $ids)
            ->each(function (User $user) use ($topik, $judul, $pesan, $path, &$diproses) {
                try {
                    $user->notify(new PengingatNotification($topik, $judul, $pesan, $path));
                    $diproses++;
                } catch (\Throwable $e) {
                    report($e);
                    $this->warn("Gagal untuk {$user->email}: {$e->getMessage()}");
                }
            });

        $this->info("Pengingat '{$topik}' diproses untuk {$diproses} pengguna.");

        return self::SUCCESS;
    }
}