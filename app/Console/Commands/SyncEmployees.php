<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\EmployeeService;

class SyncEmployees extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'employees:sync';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync employees from Talenta API';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $service = app(EmployeeService::class);

        try {
            $employees = $service->getAllEmployees(fresh: true);

            $this->info('✅ Berhasil menyinkronkan ' . count($employees) . ' pegawai');
            return 0;
        } catch (\Exception $e) {
            $this->error('❌ Gagal menyinkronkan pegawai: ' . $e->getMessage());
            return 1;
        }
    }
}
