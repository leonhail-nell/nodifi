<?php

declare(strict_types=1);

use App\Calculators\StructuredPayments\Data\Output;
use App\Calculators\StructuredPayments\Data\ScheduledPayment;
use App\Nodifi\Money\Money;
use Illuminate\Support\Facades\Date;
use Tests\TestCase;

uses(TestCase::class)->group('Calculators', 'AmortisationCalculator');

describe(Output::class, function () {
    it('should not display remaining principal when sum of principal is 0', function () {
        expect(new Output(
            effectiveRate: 0,
            effectiveInterestRate: 0,
            amountFinancedExBrokerage: Money::make(0),
            amountFinancedIncBrokerage: Money::make(0),
            totalAmountFinanced: Money::make(0),
            regularPayment: Money::make(0),
            totalAmountFinancedExBrokerage: Money::make(0),
            totalAmountFinancedIncBrokerage: Money::make(0),
            schedule: collect([
                new ScheduledPayment(
                    period: 1,
                    date: Date::parse('2024-08-29'),
                    remainingPrincipal: Money::make(0),
                ),
                new ScheduledPayment(
                    period: 2,
                    date: Date::parse('2024-09-29'),
                    remainingPrincipal: Money::make(0),
                ),
            ])
        ))->shouldDisplayRemainingPrincipal->toBeFalse();
    });

    it('should display remaining principal when sum of principal is greater than 0', function () {
        expect(new Output(
            effectiveRate: 0,
            effectiveInterestRate: 0,
            amountFinancedExBrokerage: Money::make(0),
            amountFinancedIncBrokerage: Money::make(0),
            totalAmountFinanced: Money::make(0),
            regularPayment: Money::make(0),
            totalAmountFinancedExBrokerage: Money::make(0),
            totalAmountFinancedIncBrokerage: Money::make(0),
            schedule: collect([
                new ScheduledPayment(
                    period: 1,
                    date: Date::parse('2024-08-29'),
                    remainingPrincipal: Money::make(0.01),
                ),
                new ScheduledPayment(
                    period: 2,
                    date: Date::parse('2024-09-29'),
                    remainingPrincipal: Money::make(0),
                ),
            ])
        ))->shouldDisplayRemainingPrincipal->toBeTrue();
    });
});
