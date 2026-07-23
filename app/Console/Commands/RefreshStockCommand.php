<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\MenuItem;
use App\Models\StockRefreshLog;

class RefreshStockCommand extends Command
{
    protected $signature = 'pos:refresh-stock';
    protected $description = 'Melakukan pemulihan stok harian otomatis ke stock_default_qty untuk menu yang diaktifkan';

    public function handle()
    {
        $currentTime = date('H:i');

        $items = MenuItem::where('is_active', true)
            ->where('auto_refresh_enabled', true)
            ->get();

        $count = 0;
        foreach ($items as $item) {
            $itemTime = $item->refresh_time ? substr($item->refresh_time, 0, 5) : '00:00';

            // Match current time hour:minute
            if ($itemTime === $currentTime) {
                $oldQty = $item->stock_qty;
                $newQty = $item->stock_default_qty;

                $item->stock_qty = $newQty;
                $item->save();

                StockRefreshLog::create([
                    'menu_item_id' => $item->id,
                    'old_qty' => $oldQty,
                    'new_qty' => $newQty,
                    'type' => 'auto',
                    'triggered_by' => null,
                    'refreshed_at' => now(),
                ]);

                $count++;
            }
        }

        $this->info("Berhasil mereset stok untuk {$count} item menu.");
        return Command::SUCCESS;
    }
}
