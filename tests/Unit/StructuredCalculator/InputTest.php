<?php

declare(strict_types=1);

use App\Calculators\StructuredPayments\Data\Input;
use App\Calculators\StructuredPayments\Enums\PaymentMode;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Money\Money;
use Tests\TestCase;

uses(TestCase::class)->group('Calculators', 'AmortisationCalculator');

describe(Input::class, function () {
    it('correctly calculates total financed amount', function () {
        expect(new Input(
            fundingAmount: Money::make(65_000),
        ))
            ->financedAmountExBrokerage->toEqual(Money::make(65_000))
            ->totalFinancedAmount->toEqual(Money::make(65_000));
    });

    it('accounts for deposit when calculating total financed amount', function () {
        expect(new Input(
            fundingAmount: Money::make(65_000),
            depositAmount: Money::make(10_000),
        ))
            ->financedAmountExBrokerage->toEqual(Money::make(55_000))
            ->totalFinancedAmount->toEqual(Money::make(55_000));
    });

    it('accounts for trade in when calculating total financed amount', function () {
        expect(new Input(
            fundingAmount: Money::make(65_000),
            tradeInAmount: Money::make(9_000),
        ))
            ->financedAmountExBrokerage->toEqual(Money::make(56_000))
            ->totalFinancedAmount->toEqual(Money::make(56_000));
    });

    it('accounts for payout when calculating total financed amount', function () {
        expect(new Input(
            fundingAmount: Money::make(65_000),
            payoutAmount: Money::make(5_000),
        ))
            ->financedAmountExBrokerage->toEqual(Money::make(70_000))
            ->totalFinancedAmount->toEqual(Money::make(70_000));
    });

    it('accounts for upfront fees when calculating total financed amount', function () {
        expect(new Input(
            fundingAmount: Money::make(65_000),
            upfrontFees: Money::make(250),
        ))
            ->financedAmountExBrokerage->toEqual(Money::make(65_250))
            ->totalFinancedAmount->toEqual(Money::make(65_250));
    });

    it('correctly calculates total amount financed', function () {
        expect(inputStructuredInput())
            ->totalFinancedAmount->toEqual(Money::make(67_050));
    });

    it('correctly calculates brokerage GST', function () {
        expect(inputStructuredInput())
            ->brokerageGst->toEqual(Money::make(200));
    });

    it('correctly calculates ITC value', function () {
        expect(inputStructuredInput())
            ->itcValue->toEqual(Money::make(50));
    });

    it('correctly calculates financed brokerage', function () {
        expect(inputStructuredInput())
            ->financedBrokerage->toEqual(Money::make(2_050));
    });

    /**
     * @param (callable(): \App\Nodifi\Enum\Values\Frequency)) $frequency
     */
    it('correctly calculates interest rate per period', function (callable $frequency, float $rate) {
        expect(inputStructuredInput(
            frequency: $frequency()
        ))->interestRatePerPeriod->toFloat()->toEqual($rate);
    })->with([
        'Weekly' => [fn () => Frequency::weekly(), 0.0016423],
        'Fortnightly' => [fn () => Frequency::fortnightly(), 0.0032846],
        'Monthly' => [fn () => Frequency::monthly(), 0.0071167],
        'Quarterly' => [fn () => Frequency::quarterly(), 0.0215024],
        'Half-Yearly' => [fn () => Frequency::halfYearly(), 0.0434672],
        'Annually' => [fn () => Frequency::annual(), 0.0888237],
    ]);

    it('correctly calculates balloon figures', function () {
        expect(inputStructuredInput())
            ->balloon->percentage->toFloat()->toEqual(0.1491424)
            ->balloonExInterest->toEqual(Money::make(9_929.34));
    });
});

function inputStructuredInput(
    Frequency $frequency = new Frequency('monthly'),
    PaymentMode $paymentMode = PaymentMode::Arrears,
): Input {
    return new Input(
        fundingAmount: Money::make(65_000),
        balloonAmount: Money::make(10_000),
        brokerageAmount: Money::make(2_000),
        itcApplicable: true,
        annualInterestRate: 8.54,
        paymentFrequency: $frequency,
        paymentMode: $paymentMode,
    );
}
