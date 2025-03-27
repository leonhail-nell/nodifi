<?php

declare(strict_types=1);

use App\Enums\FinancialMethod;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\FixedPayment;
use Brick\Math\BigDecimal;
use Tests\TestCase;

uses(TestCase::class)->group('Calculators', 'AmortisationCalculator');

describe(FixedPayment::class, function () {
    it('can resolve balloon amount as amount', function () {
        expect(FixedPayment::amount(Money::make(10_000), Money::make(65_000)))
            ->amount->toEqual(Money::make(10_000))
            ->percentage->toFloat()->toEqual(0.1538462)
            ->method->toBe(FinancialMethod::Dollar);
    });

    it('can resolve balloon amount as percentage', function () {
        expect(FixedPayment::percentage(BigDecimal::of(5.25), Money::make(65_000)))
            ->amount->toEqual(Money::make(3_412.50))
            ->percentage->toFloat()->toEqual(0.0525)
            ->method->toBe(FinancialMethod::Percentage);
    });

    it('can resolve balloon amount from financial method', function (
        FinancialMethod $method,
        Money $amountInput,
        Money $ofAmountInput,
        BigDecimal $percentageInput,
        Money $amountOutput,
        float $percentageOutput,
    ) {
        expect(FixedPayment::forMethod($method, $amountInput, $ofAmountInput, $percentageInput))
            ->amount->toEqual($amountOutput)
            ->percentage->toFloat()->toEqual($percentageOutput)
            ->method->toBe($method);
    })->with([
        'Amount' => [
            FinancialMethod::Dollar,
            Money::make(10_000),
            Money::make(65_000),
            BigDecimal::of(5), // doesn't matter; this is discarded
            Money::make(10_000),
            0.1538462,
        ],
        'Percentage' => [
            FinancialMethod::Percentage,
            Money::make(1_000),
            Money::make(65_000), // doesn't matter; this is discarded
            BigDecimal::of(5.25),
            Money::make(3_412.50),
            0.0525,
        ],
    ]);

    it('returns the percentage as a "units-per-hundred" representation', function () {
        expect(FixedPayment::amount(new Money(1_00), new Money(1_000)))
            ->asPercent()
            ->toFloat()
            ->toBe(10.0);
    });

    it('allows values with an "Infinite" percentage', function () {
        expect(FixedPayment::amount(new Money(1_00), new Money(0)))
            ->amount->toFloat()->toBe(1_00.0)
            ->asPercent()->toFloat()->toBe(0.0);
    });
});
