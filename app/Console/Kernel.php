<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Run low stock check daily at 8 AM
        $schedule->command('inventory:check-low-stock')->dailyAt('08:00');

        // Generate daily inventory report at midnight
        $schedule->command('inventory:generate-daily-report')->daily();

        // Clean up old logs weekly
        $schedule->command('logs:clean')->weekly();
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
