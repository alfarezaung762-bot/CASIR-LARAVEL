<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Transaction;
use App\Models\Setting;

class CleanHistoryCommand extends Command
{
    protected $signature = 'pos:clean-history';
    protected $description = 'Menghapus transaksi soft-delete secara hard delete permanen berdasarkan setting history_retention_days';

    public function handle()
    {
        $retentionDays = (int) (Setting::where('key', 'history_retention_days')->value('value') ?? 30);
        $thresholdDate = now()->subDays($retentionDays);

        $expiredTransactions = Transaction::where('is_deleted', true)
            ->where('deleted_at', '<', $thresholdDate)
            ->get();

        $count = $expiredTransactions->count();

        foreach ($expiredTransactions as $tx) {
            $tx->forceDelete(); // Hard delete permanent
        }

        $this->info("Berhasil menghapus permanen {$count} transaksi yang melewati batas retensi ({$retentionDays} hari).");
        return Command::SUCCESS;
    }
}
