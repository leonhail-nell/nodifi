<?php

declare(strict_types=1);

use App\Calculators\StructuredPayments\Data\Input;
use App\Calculators\StructuredPayments\Enums\PaymentFrequency;
use App\Nodifi\Enum\Values\PaymentTerm;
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

    it('accounts for financed fees when calculating total financed amount', function () {
        expect(new Input(
            fundingAmount: Money::make(65_000),
            financedFees: Money::make(250),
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

    it('correctly calculates interest rate per period', function (PaymentFrequency $frequency, float $rate) {
        expect(inputStructuredInput(
            frequency: $frequency
        ))->interestRatePerPeriod->toFloat()->toEqual($rate);
    })->with([
        'Weekly' => [PaymentFrequency::Weekly, 0.0016423],
        'Fortnightly' => [PaymentFrequency::Fortnightly, 0.0032846],
        'Monthly' => [PaymentFrequency::Monthly, 0.0071167],
        'Quarterly' => [PaymentFrequency::Quarterly, 0.0215024],
        'Half-Yearly' => [PaymentFrequency::HalfYearly, 0.0434672],
        'Annually' => [PaymentFrequency::Annual, 0.0888237],
        'Structured' => [PaymentFrequency::Structured, 0.0071167],
    ]);

    it('correctly calculates balloon figures', function () {
        expect(inputStructuredInput())
            ->balloon->percentage->toFloat()->toEqual(0.1491424)
            ->balloonExInterest->toEqual(Money::make(9_929.34));
    });
});

function inputStructuredInput(
    PaymentFrequency $frequency = PaymentFrequency::Monthly,
    PaymentTerm $paymentTerm = new PaymentTerm('In Arrears'),
): Input {
    return new Input(
        fundingAmount: Money::make(65_000),
        balloonAmount: Money::make(10_000),
        brokerageAmount: Money::make(2_000),
        itcApplicable: true,
        annualInterestRate: 8.54,
        paymentFrequency: $frequency,
        paymentTerm: $paymentTerm,
    );
}
