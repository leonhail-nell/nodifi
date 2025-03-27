<?php

declare(strict_types=1);

use App\Enablement\Support\LoanDetails;
use App\Enums\Applications\ProductType;
use App\Enums\FinancialMethod;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Money\Money;
use Illuminate\Support\Facades\Date;
use Tests\TestCase;

uses(TestCase::class);

it('uses the cost of purchases for the amount required for a secured loan', function () {
    $value = new LoanDetails(
        productType: ProductType::ChattelMortgageSSA,
        costOfPurchases: new Money(100_000),
        requestedLoanAmount: new Money(200_00),
        ppsrFeeFinanced: false,
        riskFeeFinanced: false,
        originationFeeFinanced: false,
        establishmentFeeFinanced: false,
        otherBankFeesFinanced: false,
        ppsrFee: new Money(111.11),
        riskFee: new Money(222.22),
        originationFee: new Money(333.33),
        establishmentFee: new Money(444.44),
        otherBankFees: new Money(555.55),
        paymentFrequency: Frequency::fortnightly(),
        paymentTerm: 52,
        settlementDate: null,
        balloonMethod: FinancialMethod::Dollar,
        balloonAmount: new Money(0),
        balloonPercentage: 0,
    );

    expect($value->amountRequired()->toFloat())->toBe(100_000.00);
});

it('uses the requested amount for the amount required for an unsecured loan', function () {
    $value = new LoanDetails(
        productType: ProductType::BusinessFunding,
        costOfPurchases: new Money(100_000),
        requestedLoanAmount: new Money(200_000),
        ppsrFeeFinanced: false,
        riskFeeFinanced: false,
        originationFeeFinanced: false,
        establishmentFeeFinanced: false,
        otherBankFeesFinanced: false,
        ppsrFee: new Money(111.11),
        riskFee: new Money(222.22),
        originationFee: new Money(333.33),
        establishmentFee: new Money(444.44),
        otherBankFees: new Money(555.55),
        paymentFrequency: Frequency::fortnightly(),
        paymentTerm: 52,
        settlementDate: null,
        balloonMethod: FinancialMethod::Dollar,
        balloonAmount: new Money(0),
        balloonPercentage: 0,
    );

    expect($value->amountRequired()->toFloat())->toBe(200_000.00);
});

it('calculates the total fees with none financed', function () {
    $value = new LoanDetails(
        productType: ProductType::BusinessFunding,
        costOfPurchases: new Money(100_000),
        requestedLoanAmount: new Money(200_000),
        ppsrFeeFinanced: false,
        riskFeeFinanced: false,
        originationFeeFinanced: false,
        establishmentFeeFinanced: false,
        otherBankFeesFinanced: false,
        ppsrFee: new Money(111.11),
        riskFee: new Money(222.22),
        originationFee: new Money(333.33),
        establishmentFee: new Money(444.44),
        otherBankFees: new Money(555.55),
        paymentFrequency: Frequency::fortnightly(),
        paymentTerm: 52,
        settlementDate: null,
        balloonMethod: FinancialMethod::Dollar,
        balloonAmount: new Money(0),
        balloonPercentage: 0,
    );

    expect($value->totalFees()->toFloat())->toBe(1_666.65);
    expect($value->totalFinancedFees()->toFloat())->toBe(0.0);
    expect($value->totalUpfrontFees()->toFloat())->toBe(1_666.65);
});

it('calculates the total financed fees with all financed', function () {
    $value = new LoanDetails(
        productType: ProductType::BusinessFunding,
        costOfPurchases: new Money(100_000),
        requestedLoanAmount: new Money(200_000),
        ppsrFeeFinanced: true,
        riskFeeFinanced: true,
        originationFeeFinanced: true,
        establishmentFeeFinanced: true,
        otherBankFeesFinanced: true,
        ppsrFee: new Money(111.11),
        riskFee: new Money(222.22),
        originationFee: new Money(333.33),
        establishmentFee: new Money(444.44),
        otherBankFees: new Money(555.55),
        paymentFrequency: Frequency::fortnightly(),
        paymentTerm: 52,
        settlementDate: null,
        balloonMethod: FinancialMethod::Dollar,
        balloonAmount: new Money(0),
        balloonPercentage: 0,
    );

    expect($value->totalFees()->toFloat())->toBe(1_666.65);
    expect($value->totalFinancedFees()->toFloat())->toBe(1_666.65);
    expect($value->totalUpfrontFees()->toFloat())->toBe(0.0);
});

it('calculates the total financed fees with some financed', function () {
    $value = new LoanDetails(
        productType: ProductType::BusinessFunding,
        costOfPurchases: new Money(100_000),
        requestedLoanAmount: new Money(200_000),
        ppsrFeeFinanced: true,
        riskFeeFinanced: false,
        originationFeeFinanced: true,
        establishmentFeeFinanced: false,
        otherBankFeesFinanced: true,
        ppsrFee: new Money(111.11),
        riskFee: new Money(222.22),
        originationFee: new Money(333.33),
        establishmentFee: new Money(444.44),
        otherBankFees: new Money(555.55),
        paymentFrequency: Frequency::fortnightly(),
        paymentTerm: 52,
        settlementDate: null,
        balloonMethod: FinancialMethod::Dollar,
        balloonAmount: new Money(0),
        balloonPercentage: 0,
    );

    expect($value->totalFees()->toFloat())->toBe(1_666.65);
    expect($value->totalFinancedFees()->toFloat())->toBe(999.99);
    expect($value->totalUpfrontFees()->toFloat())->toBe(666.66);
});

it('calculates the maturity date', function () {
    $value = new LoanDetails(
        productType: ProductType::BusinessFunding,
        costOfPurchases: new Money(100_000),
        requestedLoanAmount: new Money(200_000),
        ppsrFeeFinanced: true,
        riskFeeFinanced: false,
        originationFeeFinanced: true,
        establishmentFeeFinanced: false,
        otherBankFeesFinanced: true,
        ppsrFee: new Money(111.11),
        riskFee: new Money(222.22),
        originationFee: new Money(333.33),
        establishmentFee: new Money(444.44),
        otherBankFees: new Money(555.55),
        paymentFrequency: Frequency::fortnightly(),
        paymentTerm: 52,
        settlementDate: Date::parse('2020-02-01 21:30:58'),
        balloonMethod: FinancialMethod::Dollar,
        balloonAmount: new Money(0),
        balloonPercentage: 0,
    );

    expect($value->maturityDate())->toEqual(Date::parse('2022-01-29 00:00:00'));
});

it('calculates the maturity date whhen the frequency is months', function () {
    $value = new LoanDetails(
        productType: ProductType::BusinessFunding,
        costOfPurchases: new Money(100_000),
        requestedLoanAmount: new Money(200_000),
        ppsrFeeFinanced: true,
        riskFeeFinanced: false,
        originationFeeFinanced: true,
        establishmentFeeFinanced: false,
        otherBankFeesFinanced: true,
        ppsrFee: new Money(111.11),
        riskFee: new Money(222.22),
        originationFee: new Money(333.33),
        establishmentFee: new Money(444.44),
        otherBankFees: new Money(555.55),
        paymentFrequency: Frequency::monthly(),
        paymentTerm: 7,
        settlementDate: Date::parse('2020-02-01 21:30:58'),
        balloonMethod: FinancialMethod::Dollar,
        balloonAmount: new Money(0),
        balloonPercentage: 0,
    );

    expect($value->maturityDate())->toEqual(Date::parse('2020-09-01 00:00:00'));
});

it('does not calculate the maturity date if no settlement date is available', function () {
    $value = new LoanDetails(
        productType: ProductType::BusinessFunding,
        costOfPurchases: new Money(100_000),
        requestedLoanAmount: new Money(200_000),
        ppsrFeeFinanced: true,
        riskFeeFinanced: false,
        originationFeeFinanced: true,
        establishmentFeeFinanced: false,
        otherBankFeesFinanced: true,
        ppsrFee: new Money(111.11),
        riskFee: new Money(222.22),
        originationFee: new Money(333.33),
        establishmentFee: new Money(444.44),
        otherBankFees: new Money(555.55),
        paymentFrequency: Frequency::fortnightly(),
        paymentTerm: 52,
        settlementDate: null,
        balloonMethod: FinancialMethod::Dollar,
        balloonAmount: new Money(0),
        balloonPercentage: 0,
    );

    expect($value->maturityDate())->toBeNull();
});
