<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\TalentaService;

class SyncTalentaEmployees extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'talenta:sync';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync semua data karyawan dari Talenta ke cache';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $service = app(TalentaService::class);
        $employees = $service->getAllEmployees(true); // fresh = true

        $this->info('✅ Data karyawan berhasil disinkronisasi ke cache (' . count($employees) . ' pegawai).');
    }
}
