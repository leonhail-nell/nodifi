<?php

namespace App\Console;

use App\Console\Commands\BidDocumentReport;
use App\Console\Commands\ExpirePrivacyDisclosures;
use App\Console\Commands\SynchroniseProductBible;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Laravel\Horizon\Console\SnapshotCommand;

class Kernel extends ConsoleKernel
{
    protected $commands = [
        \App\OpenApi\Commands\GenerateDocumentation::class,
    ];

    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        $schedule->command(BidDocumentReport::class)->weeklyOn(1, '08:00')->timezone('Australia/Adelaide');

        $schedule->command(SynchroniseProductBible::class)->dailyAt('00:07')->timezone('Australia/Adelaide');

        $schedule->command(ExpirePrivacyDisclosures::class)->dailyAt('00:11')->timezone('Australia/Adelaide');

        $schedule->command(SnapshotCommand::class)->everyFiveMinutes();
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
