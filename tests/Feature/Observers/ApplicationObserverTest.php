<?php

declare(strict_types=1);

namespace Tests\Feature\Observers;

use App\Models\Application\Application;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Observers\Application\ApplicationObserver;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe(ApplicationObserver::class, function () {
    it('will default the settlement date to now if it\'s not already set', function () {
        Date::setTestNow('2024-10-11 11:00:00');

        $application = Application::factory()->consumerIndividual()->create([
            'settlement_date' => null,
        ]);

        $application->loan->update([
            'estimated_settlement' => null,
        ]);

        $application->update([
            'status' => ApplicationStatus::closedWon(),
        ]);

        expect($application->settlement_date->toDateTimeString())
            ->toBe(Date::createFromTimeString('2024-10-11 11:00:00')->toDateTimeString());
    });

    it('will not update settlement date if already set', function () {
        Date::setTestNow('2024-10-12 11:00:00');

        $application = Application::factory()->consumerIndividual()->create([
            'settlement_date' => Date::createFromTimeString('2024-10-11 11:00:00'),
        ]);

        $application->update([
            'status' => ApplicationStatus::closedWon(),
        ]);

        expect($application->settlement_date->toDateTimeString())
            ->toBe(Date::createFromTimeString('2024-10-11 11:00:00')->toDateTimeString());
    });

    it('will default the settlement date from the estimated settlement date', function () {
        Date::setTestNow('2024-10-11 11:00:00');

        $application = Application::factory()->consumerIndividual()->create([
            'settlement_date' => null,
        ]);

        $application->loan->update([
            'estimated_settlement' => Date::parse('2024-10-10'),
        ]);

        $application->update([
            'status' => ApplicationStatus::closedWon(),
        ]);

        expect($application->settlement_date->toDateTimeString())
            ->toBe(Date::createFromTimeString('2024-10-10 00:00:00')->toDateTimeString());
    });

    it('will default the settlement date to now if the estimated settlement is a future date', function () {
        Date::setTestNow('2025-06-04 00:00:00');

        $application = Application::factory()->consumerIndividual()->create([
            'settlement_date' => null,
        ]);

        $application->loan->update([
            'estimated_settlement' => Date::parse('2025-06-09'),
        ]);

        $application->update([
            'status' => ApplicationStatus::closedWon(),
        ]);

        expect($application->settlement_date->toDateTimeString())
            ->toBe(Date::createFromTimeString('2025-06-04 00:00:00')->toDateTimeString());
    });
});
