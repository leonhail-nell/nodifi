<?php

declare(strict_types=1);

use App\Calculators\StructuredPayments\Data\Input;
use App\Calculators\StructuredPayments\Enums\PaymentFrequency;
use App\Enums\Applications\ProductType;
use App\Nodifi\Enum\Values\PaymentTerm;
use App\Nodifi\Money\Money;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)->group('Calculators', 'AmortisationCalculator');

describe(Input::class, function () {
    it('correctly calculates total financed amount', function () {
        expect(new Input(
            type: ProductType::ChattelMortgageSSA,
            annualInterestRate: 8.54,
            fundingAmount: Money::make(65_000),
        ))
            ->financedAmountExBrokerage->toEqual(Money::make(65_000))
            ->totalFinancedAmount->toEqual(Money::make(65_000));
    });

    it('accounts for deposit when calculating total financed amount', function () {
        expect(new Input(
            type: ProductType::ChattelMortgageSSA,
            annualInterestRate: 8.54,
            fundingAmount: Money::make(65_000),
            depositAmount: Money::make(10_000),
        ))
            ->financedAmountExBrokerage->toEqual(Money::make(55_000))
            ->totalFinancedAmount->toEqual(Money::make(55_000));
    });

    it('accounts for trade in when calculating total financed amount', function () {
        expect(new Input(
            type: ProductType::ChattelMortgageSSA,
            annualInterestRate: 8.54,
            fundingAmount: Money::make(65_000),
            tradeInAmount: Money::make(9_000),
        ))
            ->financedAmountExBrokerage->toEqual(Money::make(56_000))
            ->totalFinancedAmount->toEqual(Money::make(56_000));
    });

    it('accounts for payout when calculating total financed amount', function () {
        expect(new Input(
            type: ProductType::ChattelMortgageSSA,
            annualInterestRate: 8.54,
            fundingAmount: Money::make(65_000),
            payoutAmount: Money::make(5_000),
        ))
            ->financedAmountExBrokerage->toEqual(Money::make(70_000))
            ->totalFinancedAmount->toEqual(Money::make(70_000));
    });

    it('accounts for financed fees when calculating total financed amount', function () {
        expect(new Input(
            type: ProductType::ChattelMortgageSSA,
            annualInterestRate: 8.54,
            fundingAmount: Money::make(65_000),
            establishmentFee: Money::make(250),
            establishmentFeeFinanced: true,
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
            ->balloon->percentage->toFloat()->toEqual(0.1538462)
            ->balloonExInterest->toEqual(Money::make(9_929.34));
    });

    it('can calculate novated lease inputs for a non-fuel efficient car where lct applies', function () {
        expect(new Input(
            type: ProductType::LeaseNovatedLease,
            annualInterestRate: 8.54,
            costOfGoodsSubjectToGst: Money::make(100_000),
            totalGstFreeAmount: Money::make(0),
            isCarLoan: true,
            lctApplies: true,
            isFuelEfficient: false,
        ))
            ->financedAmountExBrokerage->toEqual(Money::make(112_495.90))
            ->gstAmount->toEqual(Money::make(10_000))
            ->luxuryCarTax->toEqual(Money::make(8_829.90))
            ->claimableGst->toEqual(Money::make(6_334))
            ->nonClaimableGst->toEqual(Money::make(3_666.00))
            ->totalBalancePayable->toEqual(Money::make(118_829.90));
    });

    it('can calculate novated lease inputs for a non-fuel efficient car where lct does not apply', function () {
        expect(new Input(
            type: ProductType::LeaseNovatedLease,
            annualInterestRate: 8.54,
            costOfGoodsSubjectToGst: Money::make(80_000),
            totalGstFreeAmount: Money::make(0),
            isCarLoan: true,
            lctApplies: false,
            isFuelEfficient: false,
        ))
            ->financedAmountExBrokerage->toEqual(Money::make(81_666))
            ->gstAmount->toEqual(Money::make(8_000))
            ->luxuryCarTax->toEqual(Money::make(0))
            ->claimableGst->toEqual(Money::make(6_334))
            ->nonClaimableGst->toEqual(Money::make(1_666))
            ->totalBalancePayable->toEqual(Money::make(88_000));
    });

    it('can calculate novated lease inputs for a efficient car where lct applies', function () {
        expect(new Input(
            type: ProductType::LeaseNovatedLease,
            annualInterestRate: 8.54,
            costOfGoodsSubjectToGst: Money::make(90_000),
            totalGstFreeAmount: Money::make(0),
            isCarLoan: true,
            lctApplies: true,
            isFuelEfficient: true,
        ))
            ->financedAmountExBrokerage->toEqual(Money::make(94_949.90))
            ->gstAmount->toEqual(Money::make(9_000))
            ->luxuryCarTax->toEqual(Money::make(2_283.90))
            ->claimableGst->toEqual(Money::make(6_334))
            ->nonClaimableGst->toEqual(Money::make(2_666))
            ->totalBalancePayable->toEqual(Money::make(101_283.90));
    });

    it('can calculate novated lease inputs for a efficient car where lct does not apply', function () {
        expect(new Input(
            type: ProductType::LeaseNovatedLease,
            annualInterestRate: 8.54,
            costOfGoodsSubjectToGst: Money::make(75_000),
            totalGstFreeAmount: Money::make(0),
            isCarLoan: true,
            lctApplies: false,
            isFuelEfficient: true,
        ))
            ->financedAmountExBrokerage->toEqual(Money::make(76_166))
            ->gstAmount->toEqual(Money::make(7_500))
            ->luxuryCarTax->toEqual(Money::make(0))
            ->claimableGst->toEqual(Money::make(6_334))
            ->nonClaimableGst->toEqual(Money::make(1_166))
            ->totalBalancePayable->toEqual(Money::make(82_500));
    });

    it('correctly calculates claimable gst when it is below the maximum', function () {
        expect(new Input(
            type: ProductType::LeaseNovatedLease,
            annualInterestRate: 8.54,
            costOfGoodsSubjectToGst: Money::make(54_000),
            totalGstFreeAmount: Money::make(0),
            isCarLoan: true,
            lctApplies: false,
            isFuelEfficient: true,
        ))
            ->financedAmountExBrokerage->toEqual(Money::make(54_000))
            ->gstAmount->toEqual(Money::make(5_400))
            ->luxuryCarTax->toEqual(Money::make(0))
            ->claimableGst->toEqual(Money::make(5_400))
            ->nonClaimableGst->toEqual(Money::make(0))
            ->totalBalancePayable->toEqual(Money::make(59_400));
    });

    it('correctly sets the goal seek parameters', function (
        PaymentTerm $paymentTerm,
        Money $balloonAmount,
        int $periods,
        Money $goalSeekValue,
        int $goalSeekTarget,
    ) {
        expect(inputStructuredInput(
            paymentTerm: $paymentTerm,
            balloonAmount: $balloonAmount,
            periods: $periods,
        ))
            ->goalSeekValue->toEqual($goalSeekValue)
            ->goalSeekTarget->toBe($goalSeekTarget);
    })->with([
        'In Arrears - With Balloon' => [
            fn () => PaymentTerm::inArrears(),
            Money::make(10_000),
            48,
            Money::make(10_000),
            47,
        ],
        'In Arrears - Without Balloon' => [
            fn () => PaymentTerm::inArrears(),
            Money::make(0),
            48,
            Money::make(0),
            47,
        ],
        'In Advance - With Balloon' => [
            fn () => PaymentTerm::inAdvance(),
            Money::make(10_000),
            48,
            Money::make(9_929.34),
            47,
        ],
        'In Advance - Without Balloon' => [
            fn () => PaymentTerm::inAdvance(),
            Money::make(0),
            48,
            Money::make(0),
            47,
        ],
    ]);

    it('calculates financed and upfront fees correctly', function () {
        expect(new Input(
            type: ProductType::ChattelMortgageSSA,
            originationFee: Money::make(250.00),
            originationFeeFinanced: true,
            lenderRebate: Money::make(10.00),
            establishmentFee: Money::make(250.00),
            establishmentFeeFinanced: true,
            riskFee: Money::make(10.00),
            riskFeeFinanced: false,
            ppsrFee: Money::make(10.00),
            ppsrFeeFinanced: false,
            otherBankFees: Money::make(10.00),
            otherBankFeesFinanced: false,
        ))
            ->financedFees->toFloat()->toBe(500.00)
            ->upfrontFees->toFloat()->toBe(30.00);
    });

    it('includes GST on property and stamp duty in total financed amount', function () {
        expect(new Input(
            type: ProductType::ChattelMortgageSSA,
            annualInterestRate: 8.54,
            fundingAmount: Money::make(500_000),
            depositAmount: Money::make(50_000),
            gstOnProperty: Money::make(50_000),
            stampDuty: Money::make(25_000),
        ))
            ->financedAmountExBrokerage->toEqual(Money::make(525_000))
            ->totalFinancedAmount->toEqual(Money::make(525_000));
    });

    it('excludes financed policies in total amount financed', function (
        ProductType $producType,
        Money $expected,
    ) {
        expect(new Input(
            type: $producType,
            purchaseAmountExGst: Money::make(45_000),
            fundingAmount: Money::make(45_000),
            payoutAmount: Money::make(1_000),
            financedPolicies: Money::make(5_000),
            depositAmount: Money::make(7_000),
            tradeInAmount: Money::make(2_000),
        ))->financedAmountExBrokerage->toEqual($expected);
    })->with([
        ProductType::ChattelMortgageSSA->toLabel() => [fn () => ProductType::ChattelMortgageSSA, Money::make(42_000)],
        ProductType::ConsumerLoan->toLabel() => [fn () => ProductType::ConsumerLoan, Money::make(42_000)],
        ProductType::LeaseNovatedLease->toLabel() => [fn () => ProductType::LeaseNovatedLease, Money::make(5_000)],
        ProductType::RentalOperatingLease->toLabel() => [fn () => ProductType::RentalOperatingLease, Money::make(42_000)],
        ProductType::InsurancePremiumFunding->toLabel() => [fn () => ProductType::InsurancePremiumFunding, Money::make(37_000)],
        ProductType::BusinessFunding->toLabel() => [fn () => ProductType::BusinessFunding, Money::make(37_000)],
        ProductType::PersonalLoan->toLabel() => [fn () => ProductType::PersonalLoan, Money::make(37_000)],
        ProductType::InvestmentCommercialProperty->toLabel() => [fn () => ProductType::InvestmentCommercialProperty, Money::make(42_000)],
    ]);
});

function inputStructuredInput(
    PaymentFrequency $frequency = PaymentFrequency::Monthly,
    PaymentTerm $paymentTerm = new PaymentTerm('In Arrears'),
    Money $balloonAmount = new Money(10_000),
    int $periods = 60,
): Input {
    return new Input(
        type: ProductType::ChattelMortgageSSA,
        periods: $periods,
        fundingAmount: Money::make(65_000),
        balloonAmount: $balloonAmount,
        brokerageAmount: Money::make(2_000),
        itcApplicable: true,
        annualInterestRate: 8.54,
        paymentFrequency: $frequency,
        paymentTerm: $paymentTerm,
    );
}
