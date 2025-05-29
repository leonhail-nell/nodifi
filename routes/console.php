<?php

use App\Console\Commands\BidDocumentReport;
use App\Console\Commands\CheckSMSStatus;
use App\Console\Commands\ExpirePrivacyDisclosures;
use App\Console\Commands\SynchroniseProductBible;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

Schedule::command(BidDocumentReport::class)->weeklyOn(1, '08:00')->timezone('Australia/Adelaide');

Schedule::command(SynchroniseProductBible::class)->dailyAt('00:07')->timezone('Australia/Adelaide');

Schedule::command(ExpirePrivacyDisclosures::class)->dailyAt('00:11')->timezone('Australia/Adelaide');

// Atlas TRO sync
Schedule::command('tenants:run "app:nodificrm:sync" --tenants=386db926-eb40-433a-8b5f-9db690056e41 --argument groupId=964407467975421952 -vvv')
    ->environments(['production'])
    ->dailyAt('01:00')->timezone('Australia/Adelaide');

// Maglane TRO sync
Schedule::command('tenants:run "app:nodificrm:sync" --tenants=386db926-eb40-433a-8b5f-9db690056e41 --argument groupId=925599625322942464 -vvv')
    ->environments(['production'])
    ->dailyAt('01:30')->timezone('Australia/Adelaide');

// Equifax Monthly Billing Report
Schedule::command('tenants:run "report:equifax-billing-report" --tenants=386db926-eb40-433a-8b5f-9db690056e41')
    ->environments(['production'])
    ->monthlyOn(1, '05:00')->timezone('Australia/Adelaide');

// Check SMS Magic status five seconds for production tenant
Schedule::command(CheckSMSStatus::class, ['386db926-eb40-433a-8b5f-9db690056e41'])
    ->environments(['production'])
    ->everyFiveSeconds()
    ->timezone('Australia/Adelaide');
