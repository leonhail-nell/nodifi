<?php

declare(strict_types=1);

use App\Calculators\StructuredPayments\Data\AdditionalPayment;
use App\Calculators\StructuredPayments\Data\ScheduledPayment;
use App\Models\Application\AmortisationSchedule;
use App\Nodifi\Money\Money;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)->group('Calculators', 'AmortisationCalculator');

describe(AmortisationSchedule::class, function () {
    it('can transform an amortisation schedule record into a scheduled payment', function () {
        $schedule = AmortisationSchedule::factory()->make([
            'payment_date' => '2024-08-23',
            'period' => 1,
            'principal' => 764.89,
            'interest' => 476.82,
            'remaining_principal' => 66_235.11,
            'running_balance' => 83_260.89,
            'amount' => 1_241.71,
        ]);

        expect($schedule->toScheduledPayment())
            ->toBeInstanceOf(ScheduledPayment::class)
            ->period->toBe(1)
            ->date->toDateString()->toBe('2024-08-23')
            ->principal->toEqual(Money::make(764.89))
            ->interest->toEqual(Money::make(476.82))
            ->remainingPrincipal->toEqual(Money::make(66_235.11))
            ->runningBalance->toEqual(Money::make(83_260.89))
            ->amount->toEqual(Money::make(1_241.71))
            ->additionalPayment->amount->toEqual(Money::make(0));
    });

    it('can transform an amortisation schedule record into a scheduled payment with an additional payment', function () {
        $schedule = AmortisationSchedule::factory()->withAdditionalPayment(2_000)->make([
            'period' => 2,
            'payment_date' => '2024-09-23',
        ]);

        expect($schedule->toScheduledPayment())
            ->additionalPayment->toBeInstanceOf(AdditionalPayment::class)
            ->additionalPayment->period->toBe(2)
            ->additionalPayment->date->toDateString()->toBe('2024-09-23')
            ->additionalPayment->amount->toEqual(Money::make(2_000))
            ->additionalPayment->plusRegularPayment->toBeFalse();
    });

    it('can transform an amortisation schedule record into a scheduled payment with an additional payment that includes regular payment', function () {
        $schedule = AmortisationSchedule::factory()->withAdditionalPayment(2_000, true)->make([
            'period' => 2,
            'payment_date' => '2024-09-23',
        ]);

        expect($schedule->toScheduledPayment())
            ->additionalPayment->toBeInstanceOf(AdditionalPayment::class)
            ->additionalPayment->period->toBe(2)
            ->additionalPayment->date->toDateString()->toBe('2024-09-23')
            ->additionalPayment->amount->toEqual(Money::make(2_000))
            ->additionalPayment->plusRegularPayment->toBeTrue();
    });
});
