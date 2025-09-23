<?php

use App\Console\Commands\CheckSMSStatus;
use App\Console\Commands\ExpirePrivacyDisclosures;
use App\Console\Commands\SynchroniseProductBible;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

Schedule::command(SynchroniseProductBible::class)
    ->environments(['production'])
    ->dailyAt('00:07')
    ->timezone('Australia/Adelaide');

Schedule::command(ExpirePrivacyDisclosures::class)->dailyAt('00:11')->timezone('Australia/Adelaide');

// Atlas TRO sync
Schedule::command('app:nodificrm:sync --groupId=964407467975421952 -vvv')
    ->environments(['production'])
    ->dailyAt('01:00')->timezone('Australia/Adelaide');

// Maglane TRO sync
Schedule::command('app:nodificrm:sync --groupId=925599625322942464 -vvv')
    ->environments(['production'])
    ->dailyAt('01:30')->timezone('Australia/Adelaide');

// Equifax Monthly Billing Report
Schedule::command('report:equifax-billing-report')
    ->environments(['production'])
    ->monthlyOn(1, '05:00')->timezone('Australia/Adelaide');

// Check SMS Magic status every five seconds in production
Schedule::command(CheckSMSStatus::class)
    ->environments(['production'])
    ->everyFiveSeconds()
    ->timezone('Australia/Adelaide');
