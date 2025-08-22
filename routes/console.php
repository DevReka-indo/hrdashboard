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

// Hapus cache setiap Bulan
Schedule::command('cache:clear')->weekly();
// Schedule::command('cache:clear')->everyMinute();
