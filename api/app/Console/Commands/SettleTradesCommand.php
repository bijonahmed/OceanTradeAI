<?php

namespace App\Console\Commands;

use App\Models\Trade;
use App\Services\TradeCommissionService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class SettleTradesCommand extends Command
{
    protected $signature = 'app:settle-trades';

    protected $description = 'Mark trades as completed when their end time has passed';

    public function handle()
    {
        $customTimeZone = 'Asia/Dhaka';
        $now            = Carbon::now($customTimeZone)->format('Y-m-d H:i:s');

        $updated = Trade::where('status', 0)
            ->whereNotNull('end_datetime')
            ->where('end_datetime', '<=', $now)
            ->update([
                'status'           => 1,
                'return_amount'    => DB::raw('tradeAmount + net_profit'),
                'request_datetime' => $now,
                'updated_at'       => $now,
            ]);

        $this->info("Completed trades updated: {$updated}");

        // Credit pending 10-level profit commissions of the settled trades.
        app(TradeCommissionService::class)->distributePendingForCompletedTrades();

        return 0;
    }
}
