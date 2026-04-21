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
    describe('enquiry_reference', function () {
        it('generates an enquiry reference when creating an application', function () {
            $application = Application::factory()->consumerIndividual()->create();

            expect($application->enquiry_reference)
                ->toBeString()
                ->toMatch('/^[ABCDEFGHJKLMNPQRSTUVWXYZ]{2}-[23456789]{4}$/');
        });

        it('does not override an existing enquiry reference', function () {
            $application = Application::factory()->consumerIndividual()->create([
                'enquiry_reference' => 'AB-2345',
            ]);

            expect($application->enquiry_reference)->toBe('AB-2345');
        });

        it('generates unique enquiry references across multiple applications', function () {
            $applications = Application::factory()->count(10)->create([
                'enquiry_reference' => null,
            ]);

            $references = $applications->pluck('enquiry_reference');

            expect($references->unique()->count())->toBe(10);
        });
    });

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

    it('records an initial status change with out_of null and into new when an application is created', function () {
        $application = Application::factory()
            ->consumerIndividual()
            ->create();

        expect($application->statusChanges)->toHaveCount(1);

        $change = $application->statusChanges->first();

        expect($change->out_of)->toBeNull()
            ->and($change->into)->toEqual(ApplicationStatus::new());
    });

    it('records a status change row for each status transition', function () {
        $application = Application::factory()
            ->consumerIndividual()
            ->create();

        $application->update(['status' => ApplicationStatus::draft()]);
        $application->update(['status' => ApplicationStatus::review()]);
        $application->update(['status' => ApplicationStatus::submitted()]);

        $changes = $application->statusChanges()->get();

        expect($changes)
            ->toHaveCount(4)
            ->and($changes->get(0))
            ->out_of->toBeNull()
            ->into->toEqual(ApplicationStatus::new())
            ->and($changes->get(1))
            ->out_of->toEqual(ApplicationStatus::new())
            ->into->toEqual(ApplicationStatus::draft())
            ->and($changes->get(2))
            ->out_of->toEqual(ApplicationStatus::draft())
            ->into->toEqual(ApplicationStatus::review())
            ->and($changes->get(3))
            ->out_of->toEqual(ApplicationStatus::review())
            ->into->toEqual(ApplicationStatus::submitted());
    });

    it('does not record a status change when the status is unchanged', function () {
        $application = Application::factory()
            ->consumerIndividual()
            ->create();

        $application->update(['enquiry_reference' => 'ZZ-2345']);

        expect($application->statusChanges()->count())->toBe(1);
    });
});
