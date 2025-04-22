<?php

declare(strict_types=1);

use App\Calculators\StructuredPayments\AmortisationReport;
use App\Models\Application\Application;
use App\Nodifi\Money\Money;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)->group('Calculators', 'AmortisationCalculator');

describe(AmortisationReport::class, function () {
    it('requires an application to have a loan', function () {
        new AmortisationReport(
            Application::factory()->create(),
        );
    })->throws(InvalidArgumentException::class, 'Application has no loan.');

    it('defaults to the current date', function () {
        expect(new AmortisationReport(Application::factory()
            ->amortisation()
            ->create()
        ))->reportDate->toDateString()->toEqual(today()->toDateString());
    });

    it('correctly filters the schedule', function () {
        test()->travelTo('2024-08-18');

        expect(new AmortisationReport(
            Application::factory()
                ->amortisation()
                ->create(),
            Date::parse('2026-08-18'),
        ))
            ->schedule->first()->date->toDateString()->toBe('2026-09-18')
            ->schedule->toHaveCount(36)
            ->nextTwelveMonths->toHaveCount(12)
            ->nextTwelveMonths->last()->date->toDateString()->toBe('2027-08-18')
            ->nextTwelveMonthsPayments->toEqual(Money::make(14_900.52))
            ->payment->toEqual(Money::make(1_241.71));
    });

    it('correctly filters the structured payments', function () {
        test()->travelTo('2024-08-18');

        expect(new AmortisationReport(
            Application::factory()
                ->balancedAmortisation()
                ->create(),
            Date::parse('2026-08-18'),
        ))
            ->scheduledPayments->toHaveCount(2)
            ->scheduledPayments->first()->period->toBe(25)
            ->scheduledPayments->first()->date->toDateString()->toEqual('2026-09-18')
            ->scheduledPayments->first()->amount->toEqual(Money::make(2_000.00))
            ->scheduledPayments->last()->period->toBe(36)
            ->scheduledPayments->last()->date->toDateString()->toEqual('2027-08-18')
            ->scheduledPayments->last()->amount->toEqual(Money::make(1_500.00));
    });

    it('correctly sets the remaining balance, principal, and interest', function () {
        test()->travelTo('2024-08-18');

        expect(new AmortisationReport(
            Application::factory()
                ->amortisation()
                ->create(),
            Date::parse('2026-08-18'),
        ))->remainingBalance->toEqual(Money::make(54_701.56));
    });

    it('handles a calculator that is missing a schedule', function () {
        test()->travelTo('2024-10-01');

        expect(new AmortisationReport(
            Application::factory()
                ->amortisation()
                ->create(),
            Date::today()->addMonths(60),
        ))->remainingBalance->toEqual(Money::make(0));
    });
});
