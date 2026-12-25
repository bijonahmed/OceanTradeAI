<?php

namespace App\Console\Commands;

use App\Http\Controllers\Mining\MiningRentalController;
use Illuminate\Console\Command;

class ExpireMiningRentals extends Command
{
    protected $signature = 'mining:expire-rentals';

    protected $description = 'Expire finished mining rentals (reset boost levels) and auto-complete due mining cycles';

    public function handle(): int
    {
        $controller = app(MiningRentalController::class);

        $expired = $controller->expireStaleRentals(null);
        $cycles  = $controller->finalizeDueCycles(null);

        $this->info("Expired rentals: {$expired}. Completed cycles: {$cycles}.");

        return self::SUCCESS;
    }
}
