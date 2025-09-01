<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Facades\Log;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Sinkronisasi Pegawai setiap tengah malam
Schedule::command('talenta:sync')->daily();
//  Schedule::command('talenta:sync')->everyMinute();

// Hapus cache setiap Minggu
Schedule::command('cache:clear')->weekly();
// Schedule::command('cache:clear')->everyMinute();

// Jadwalkan command untuk dijalankan
Schedule::command('dinas:delete-expired')->everySixHours($minutes = 0);
// ->everySixHours($minutes = 0);
// ->everyMinute();
// ->dailyAt('00:00');

// Jadwalkan Sinkronisasi data Employees ke database setiap hari pukul 00:00 UTC / 06:00 WIB
Schedule::command('employees:sync')->daily();
