<?php

declare(strict_types=1);

use App\Enablement\Support\LoanDetails;
use App\Enums\Applications\ProductType;
use App\Enums\FinancialMethod;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Money\Money;
use Brick\Math\BigDecimal;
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
        brokerageMethod: FinancialMethod::Dollar,
        brokerageAmountIncGst: new Money(),
        brokeragePercentageIncGst: BigDecimal::zero(),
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
        brokerageMethod: FinancialMethod::Dollar,
        brokerageAmountIncGst: new Money(),
        brokeragePercentageIncGst: BigDecimal::zero(),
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
        brokerageMethod: FinancialMethod::Dollar,
        brokerageAmountIncGst: new Money(),
        brokeragePercentageIncGst: BigDecimal::zero(),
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
        brokerageMethod: FinancialMethod::Dollar,
        brokerageAmountIncGst: new Money(),
        brokeragePercentageIncGst: BigDecimal::zero(),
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
        brokerageMethod: FinancialMethod::Dollar,
        brokerageAmountIncGst: new Money(),
        brokeragePercentageIncGst: BigDecimal::zero(),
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
        brokerageMethod: FinancialMethod::Dollar,
        brokerageAmountIncGst: new Money(),
        brokeragePercentageIncGst: BigDecimal::zero(),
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
        brokerageMethod: FinancialMethod::Dollar,
        brokerageAmountIncGst: new Money(),
        brokeragePercentageIncGst: BigDecimal::zero(),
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
        brokerageMethod: FinancialMethod::Dollar,
        brokerageAmountIncGst: new Money(),
        brokeragePercentageIncGst: BigDecimal::zero(),
    );

    expect($value->maturityDate())->toBeNull();
});

it('calculated brokerage', function (
    ?float $brokerageAmountIncGst,
    ?float $brokeragePercentageIncGst,
    FinancialMethod $brokerageMethod,
    ?float $loanAmount,
    float $expectedBrokerageAmountExGst,
    float $expectedBrokeragePercentageExGst,
    float $expectedBrokerageAmountIncGst,
    float $expectedBrokeragePercentageIncGst,
) {
    $value = new LoanDetails(
        productType: ProductType::InsurancePremiumFunding,
        costOfPurchases: new Money(100_000),
        requestedLoanAmount: new Money($loanAmount),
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
        brokerageMethod: $brokerageMethod,
        brokerageAmountIncGst: new Money($brokerageAmountIncGst),
        brokeragePercentageIncGst: BigDecimal::of($brokeragePercentageIncGst),
    );

    expect($value->brokerageIncGst())
        ->amount->toFloat()->toBe($expectedBrokerageAmountIncGst)
        ->asPercent()->toFloat()->toBe($expectedBrokeragePercentageIncGst)
        ->method->toBe($brokerageMethod);

    expect($value->brokerageExGst())
        ->amount->toFloat()->toBe($expectedBrokerageAmountExGst)
        ->asPercent()->toFloat()->toBe($expectedBrokeragePercentageExGst)
        ->method->toBe($brokerageMethod);
})->with([
    '$ Inc GST' => [
        'brokerageAmountIncGst' => 11_000,
        'brokeragePercentageIncGst' => 12.34,
        'brokerageMethod' => FinancialMethod::Dollar,
        'loanAmount' => 100_000,
        'expectedBrokerageAmountExGst' => 10_000,
        'expectedBrokeragePercentageExGst' => 10,
        'expectedBrokerageAmountIncGst' => 11_000,
        'expectedBrokeragePercentageIncGst' => 11,
    ],
    '% Inc GST' => [
        'brokerageAmountIncGst' => 1_234,
        'brokeragePercentageIncGst' => 11,
        'brokerageMethod' => FinancialMethod::Percentage,
        'loanAmount' => 100_000,
        'expectedBrokerageAmountExGst' => 10_000,
        'expectedBrokeragePercentageExGst' => 10,
        'expectedBrokerageAmountIncGst' => 11_000,
        'expectedBrokeragePercentageIncGst' => 11,
    ],
    '$ Ex GST' => [
        'brokerageAmountIncGst' => 11_000,
        'brokeragePercentageIncGst' => 1.23,
        'brokerageMethod' => FinancialMethod::Dollar,
        'loanAmount' => 100_000,
        'expectedBrokerageAmountExGst' => 10_000,
        'expectedBrokeragePercentageExGst' => 10,
        'expectedBrokerageAmountIncGst' => 11_000,
        'expectedBrokeragePercentageIncGst' => 11,
    ],
    '% Ex GST' => [
        'brokerageAmountIncGst' => 1_234,
        'brokeragePercentageIncGst' => 11,
        'brokerageMethod' => FinancialMethod::Percentage,
        'loanAmount' => 100_000,
        'expectedBrokerageAmountExGst' => 10_000,
        'expectedBrokeragePercentageExGst' => 10,
        'expectedBrokerageAmountIncGst' => 11_000,
        'expectedBrokeragePercentageIncGst' => 11,
    ],
    'Zeroes $ Inc Gst' => [
        'brokerageAmountIncGst' => 0,
        'brokeragePercentageIncGst' => 0,
        'brokerageMethod' => FinancialMethod::Dollar,
        'loanAmount' => null,
        'expectedBrokerageAmountExGst' => 0,
        'expectedBrokeragePercentageExGst' => 0,
        'expectedBrokerageAmountIncGst' => 0,
        'expectedBrokeragePercentageIncGst' => 0,
    ],
    'Zeroes % Ex Gst' => [
        'brokerageAmountIncGst' => 0,
        'brokeragePercentageIncGst' => 0,
        'brokerageMethod' => FinancialMethod::Percentage,
        'loanAmount' => null,
        'expectedBrokerageAmountExGst' => 0,
        'expectedBrokeragePercentageExGst' => 0,
        'expectedBrokerageAmountIncGst' => 0,
        'expectedBrokeragePercentageIncGst' => 0,
    ],
    'Values that Require Rounding' => [
        'brokerageAmountIncGst' => 10_000,
        'brokeragePercentageIncGst' => 0,
        'brokerageMethod' => FinancialMethod::Dollar,
        'loanAmount' => 100_000,
        'expectedBrokerageAmountExGst' => 9090.91,
        'expectedBrokeragePercentageExGst' => 9.09,
        'expectedBrokerageAmountIncGst' => 10_000,
        'expectedBrokeragePercentageIncGst' => 10,
    ],
]);
