<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Notifications\PengingatNotification;
use Illuminate\Console\Command;

class KirimPengumuman extends Command
{
    protected $signature = 'notifikasi:pengumuman {judul} {pesan}';

    protected $description = 'Kirim pengumuman ke semua orang tua (sesuai preferensi)';

    public function handle(): int
    {
        $n = 0;

        User::where('role', 'orang_tua')->each(function ($user) use (&$n) {
            try {
                $user->notify(new PengingatNotification(
                    'pengumuman',
                    $this->argument('judul'),
                    $this->argument('pesan'),
                    '/dashboard',
                ));
                $n++;
            } catch (\Throwable $e) {
                report($e);
            }
        });

        $this->info("Pengumuman diproses untuk {$n} pengguna.");

        return self::SUCCESS;
    }
}