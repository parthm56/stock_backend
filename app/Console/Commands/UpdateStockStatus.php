<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\StockEntry;



class UpdateStockStatus extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'stock:update-status';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Mark stock entries as in-stock when in_stock_date is today';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $count = StockEntry::where('in_stock_date', today())
                           ->where('status', 'pending')
                           ->update(['status' => 'in-stock']);

        $this->info("Updated $count stock entries to in-stock.");

    }
}
