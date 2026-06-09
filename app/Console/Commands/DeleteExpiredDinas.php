<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Dinas;
use Illuminate\Support\Facades\Log;

class DeleteExpiredDinas extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'dinas:delete-expired';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Delete expired dinas records';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        // Menghapus data dinas yang tanggal pulangnya sudah lewat dari hari ini
        $expiredDinas = Dinas::where('tanggal_pulang', '<', now()->format('Y-m-d'))->delete();

        // $this->info("Berhasil menghapus {$expiredDinas} data dinas yang sudah habis.");
        $message = "Berhasil menghapus {$expiredDinas} data dinas yang sudah habis.";

        $this->info($message);

        Log::info('[Scheduler dinas:delete-expired] ' . $message);

        return 0;
    }
}
