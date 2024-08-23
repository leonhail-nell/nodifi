<?php

declare(strict_types=1);

use App\Calculators\StructuredPayments\Data\AdditionalPayment;
use App\Calculators\StructuredPayments\Data\ScheduledPayment;
use App\Models\Application\AmortisationSchedule;
use App\Nodifi\Money\Money;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)->group('Calculators', 'AmortisationCalculator');

describe(ScheduledPayment::class, function () {
    it('can transform a scheduled payment into an amortisation schedule record', function () {
        expect((new ScheduledPayment(
            period: 1,
            date: $date = Date::parse('2024-08-23'),
            remainingPrincipal: Money::make(66_235.11),
            principal: Money::make(764.89),
            interest: Money::make(476.82),
            runningBalance: Money::make(83_260.89),
            amount: Money::make(1_241.71),
            additionalPayment: AdditionalPayment::none(1, $date),
        ))->toModel())
            ->toBeInstanceOf(AmortisationSchedule::class)
            ->wasRecentlyCreated->toBeFalse()
            ->payment_date->toDateString()->toBe('2024-08-23')
            ->period->toBe(1)
            ->principal->toBe(764.89)
            ->interest->toBe(476.82)
            ->remaining_principal->toBe(66_235.11)
            ->running_balance->toBe(83_260.89)
            ->amount->toBe(1_241.71)
            ->additional_payment_amount->toBe(0.0)
            ->additional_payment_includes_regular->toBeFalse();
    });

    it('can transform a scheduled payment with additional payment into an amortisation schedule record', function () {
        expect((new ScheduledPayment(
            period: 1,
            date: $date = Date::parse('2024-08-23'),
            remainingPrincipal: Money::make(66_235.11),
            principal: Money::make(764.89),
            interest: Money::make(476.82),
            runningBalance: Money::make(83_260.89),
            amount: Money::make(1_241.71),
            additionalPayment: new AdditionalPayment(period: 1, date: $date, amount: Money::make(2_000), plusRegularPayment: true)
        ))->toModel())
            ->toBeInstanceOf(AmortisationSchedule::class)
            ->additional_payment_amount->toBe(2_000.0)
            ->additional_payment_includes_regular->toBeTrue();
    });
});
