<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Schedule::command('notifikasi:pengingat misi')->dailyAt('08:00');
Schedule::command('notifikasi:pengingat belajar')->dailyAt('19:00');
Schedule::command('notifikasi:pengingat screening')->weeklyOn(1, '09:00'); // Senin
Schedule::command('notifikasi:pengingat laporan')->weeklyOn(0, '18:00');   // Minggu

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');
