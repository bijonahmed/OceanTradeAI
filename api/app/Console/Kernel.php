<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Illuminate\Support\Facades\Cache;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // $schedule->command('inspire')->hourly(); everyTwoMinutes everySecond
         //$schedule->command(command: 'app:start-command')->everySecond();
         $schedule->command(command: 'app:wallet-setup-command')->everyTwoMinutes();
         $schedule->command(command: 'app:settle-trades')->everyMinute();
         $schedule->command('mining:expire-rentals')->everyMinute();
   
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
