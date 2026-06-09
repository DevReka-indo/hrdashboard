<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Facades\Log;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Sinkronisasi Pegawai setiap tengah malam
Schedule::command('talenta:sync')->daily()->appendOutputTo(storage_path('logs/talenta-sync.log'));
//  Schedule::command('talenta:sync')->everyMinute();

// Hapus cache setiap Minggu
Schedule::command('cache:clear')->weekly()->appendOutputTo(storage_path('logs/cache-clear.log'));
// Schedule::command('cache:clear')->everyMinute()->appendOutputTo(storage_path('logs/cache-clear.log'));

// Jadwalkan command untuk dijalankan
Schedule::command('dinas:delete-expired')
->hourly()->appendOutputTo(storage_path('logs/dinas-scheduler.log'));
// ->everySixHours($minutes = 0);
// ->everyMinute()->appendOutputTo(storage_path('logs/dinas-scheduler.log'));
// ->dailyAt('00:00');
// ->hourly();

// Jadwalkan Sinkronisasi data Employees ke database setiap hari pukul 00:00 UTC / 06:00 WIB
Schedule::command('employees:sync')->daily();
