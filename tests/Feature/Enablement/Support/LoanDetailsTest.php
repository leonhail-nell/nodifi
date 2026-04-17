<?php

declare(strict_types=1);

namespace Tests\Feature\Enablement\Support;

use App\Enablement\Support\LoanDetails;
use App\Enums\Applications\ProductType;
use App\Enums\FinancialMethod;
use App\Enums\GstMethod;
use App\Models\Application\Loan;
use App\Models\Application\Purchase;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\PaymentTerm;
use App\Nodifi\Money\Money;
use Brick\Math\BigDecimal;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

function loanDetails(): LoanDetails
{
    return new LoanDetails(
        productType: ProductType::ChattelMortgageSSA,
        priceOfPurchases: new Money(100_000),
        cashDepositOfPurchases: new Money(),
        tradeInOfPurchases: new Money(),
        payoutOfPurchases: new Money(),
        priceOfFinancedPolicies: new Money(0),
        gstOfCommercialInvestmentProperties: new Money(),
        stampDutyOfCommercialInvestmentProperties: new Money(),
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
        baseRate: 0,
        loanRate: 0,
        paymentTerms: PaymentTerm::inAdvance(),
        isGstExempt: false,
        gstFreeAmount: new Money(),
        isCarLoan: false,
        lctApplies: false,
        isFuelEfficient: false,
        itcApplies: false,
        monthlyAccountKeepingFee: new Money(),
        regularRepayment: new Money(),
        isRegularRepaymentAdjusted: false,
        isEffectiveRateAdjusted: false,
        lender: null,
        lenderRebate: new Money(),
    );
}

it('uses the cost of purchases for the amount required for a secured loan', function () {
    expect(loanDetails()->amountRequired()->toFloat())->toBe(100_000.00);
});

it('uses the requested amount for the amount required for an unsecured loan', function () {
    $value = tap(loanDetails(), fn ($dto) => $dto->productType = ProductType::BusinessFunding);

    expect($value->amountRequired()->toFloat())->toBe(200_000.00);
});

it('calculates the total fees with none financed', function () {
    $value = loanDetails();

    expect($value->totalFees()->toFloat())->toBe(1_666.65);
    expect($value->totalFinancedFees()->toFloat())->toBe(0.0);
    expect($value->totalUpfrontFees()->toFloat())->toBe(1_666.65);
});

it('calculates the total financed fees with all financed', function () {
    $value = tap(loanDetails(), function ($dto) {
        $dto->ppsrFeeFinanced = true;
        $dto->riskFeeFinanced = true;
        $dto->originationFeeFinanced = true;
        $dto->establishmentFeeFinanced = true;
        $dto->otherBankFeesFinanced = true;
    });

    expect($value->totalFees()->toFloat())->toBe(1_666.65);
    expect($value->totalFinancedFees()->toFloat())->toBe(1_666.65);
    expect($value->totalUpfrontFees()->toFloat())->toBe(0.0);
});

it('calculates the total financed fees with some financed', function () {
    $value = tap(loanDetails(), function ($dto) {
        $dto->ppsrFeeFinanced = true;
        $dto->riskFeeFinanced = false;
        $dto->originationFeeFinanced = true;
        $dto->establishmentFeeFinanced = false;
        $dto->otherBankFeesFinanced = true;
    });

    expect($value->totalFees()->toFloat())->toBe(1_666.65);
    expect($value->totalFinancedFees()->toFloat())->toBe(999.99);
    expect($value->totalUpfrontFees()->toFloat())->toBe(666.66);
});

it('calculates the maturity date', function (CarbonInterface $settlementDate, PaymentTerm $paymentTerm, CarbonInterface $expectedMaturityDate) {
    $value = tap(loanDetails(), function ($dto) use ($settlementDate, $paymentTerm) {
        $dto->settlementDate = $settlementDate;
        $dto->paymentTerms = $paymentTerm;
    });

    expect($value->maturityDate())->toEqual($expectedMaturityDate);
})->with([
    'In Arrears (no balloon)' => [
        fn () => Date::parse('2025-05-28'),
        fn () => PaymentTerm::inArrears(),
        fn () => Date::parse('2027-05-26'),
    ],
    'In Advance (no balloon)' => [
        fn () => Date::parse('2025-05-28'),
        fn () => PaymentTerm::inAdvance(),
        fn () => Date::parse('2027-05-12'),
    ],
]);

it('calculates the maturity date when the frequency is months', function () {
    $value = tap(loanDetails(), function ($dto) {
        $dto->settlementDate = Date::parse('2020-02-01 21:30:58');
        $dto->paymentFrequency = Frequency::monthly();
        $dto->paymentTerm = 7;
        $dto->paymentTerms = PaymentTerm::inArrears();
    });

    expect($value->maturityDate())->toEqual(Date::parse('2020-09-01 00:00:00'));
});

it('does not calculate the maturity date if no settlement date is available', function () {
    expect(loanDetails()->maturityDate())->toBeNull();
});

it('calculates the payment term in months rounded to upper month', function () {
    expect(loanDetails()->paymentTermInMonths())->toBe(24);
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
        priceOfPurchases: new Money(100_000),
        cashDepositOfPurchases: new Money(),
        tradeInOfPurchases: new Money(),
        payoutOfPurchases: new Money(),
        priceOfFinancedPolicies: new Money(),
        gstOfCommercialInvestmentProperties: new Money(),
        stampDutyOfCommercialInvestmentProperties: new Money(),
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
        baseRate: 0,
        loanRate: 0,
        paymentTerms: PaymentTerm::inAdvance(),
        isGstExempt: false,
        gstFreeAmount: new Money(),
        isCarLoan: false,
        lctApplies: false,
        isFuelEfficient: false,
        itcApplies: false,
        monthlyAccountKeepingFee: new Money(),
        regularRepayment: new Money(),
        isRegularRepaymentAdjusted: false,
        isEffectiveRateAdjusted: false,
        lender: null,
        lenderRebate: new Money(),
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
    '% Ex GST less than 1%' => [
        'brokerageAmountIncGst' => 1_111.92,
        'brokeragePercentageIncGst' => 0.26,
        'brokerageMethod' => FinancialMethod::Percentage,
        'loanAmount' => 421_180,
        'expectedBrokerageAmountExGst' => 1_010.83,
        'expectedBrokeragePercentageExGst' => 0.24,
        'expectedBrokerageAmountIncGst' => 1_095.07,
        'expectedBrokeragePercentageIncGst' => 0.26,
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

it('calculates the security totals', function (
    ProductType $productType,
    Money $price,
    Money $requestedAmount,
    Money $cashDeposit,
    Money $tradeIn,
    Money $payout,
    Money $expectedAmountRequired,
    Money $expectedCashDeposit,
    Money $expectedTradeIn,
    Money $expectedPayout,
) {
    $value = tap(loanDetails(), function ($dto) use (
        $productType,
        $price,
        $requestedAmount,
        $cashDeposit,
        $tradeIn,
        $payout,
    ) {
        $dto->productType = $productType;
        $dto->priceOfPurchases = $price;
        $dto->requestedLoanAmount = $requestedAmount;
        $dto->cashDepositOfPurchases = $cashDeposit;
        $dto->tradeInOfPurchases = $tradeIn;
        $dto->payoutOfPurchases = $payout;
    });

    expect($value)
        ->amountRequired()->toFloat()->toBe($expectedAmountRequired->toFloat())
        ->cashDeposit()->toFloat()->toBe($expectedCashDeposit->toFloat())
        ->tradeIn()->toFloat()->toBe($expectedTradeIn->toFloat())
        ->payout()->toFloat()->toBe($expectedPayout->toFloat());
})->with([
    'Secured' => [
        'productType' => ProductType::ChattelMortgageSSA,
        'price' => new Money(100_000),
        'requestedAmount' => new Money(110_000),
        'cashDeposit' => new Money(1_000),
        'tradeIn' => new Money(2_000),
        'payout' => new Money(4_000),
        'expectedAmountRequired' => new Money(101_000),
        'expectedCashDeposit' => new Money(1_000),
        'expectedTradeIn' => new Money(2_000),
        'expectedPayout' => new Money(4_000),
    ],
    'Unsecured' => [
        'productType' => ProductType::BusinessFunding,
        'price' => new Money(100_000),
        'requestedAmount' => new Money(110_000),
        'cashDeposit' => new Money(1_000),
        'tradeIn' => new Money(2_000),
        'payout' => new Money(4_000),
        'expectedAmountRequired' => new Money(110_000),
        'expectedCashDeposit' => new Money(0),
        'expectedTradeIn' => new Money(0),
        'expectedPayout' => new Money(0),
    ],
]);

it('calculates the regular and monthly repayments', function (
    Money $regularRepayment,
    bool $isRegularRepaymentAdjusted,
    Money $monthlyAccountKeepingFee,
    Money $expectedRegularRepayment,
    Money $expectedMonthlyRepayment,
) {
    $value = tap(loanDetails(), function ($dto) use (
        $regularRepayment,
        $isRegularRepaymentAdjusted,
        $monthlyAccountKeepingFee,
    ) {
        $dto->regularRepayment = $regularRepayment;
        $dto->paymentFrequency = Frequency::fortnightly();
        $dto->isRegularRepaymentAdjusted = $isRegularRepaymentAdjusted;
        $dto->monthlyAccountKeepingFee = $monthlyAccountKeepingFee;
    });
    expect($value)
        ->adjustedRegularRepayment()->toFloat()->toBe($expectedRegularRepayment->toFloat())
        ->monthlyRepayment()->toFloat()->toBe($expectedMonthlyRepayment->toFloat());
})->with([
    'Returns the saved value if adjusted' => [
        'regularRepayment' => new Money(1_000),
        'isRegularRepaymentAdjusted' => true,
        'monthlyAccountKeepingFee' => new Money(123),
        'expectedRegularRepayment' => new Money(1_000),
        'expectedMonthlyRepayment' => new Money(2_289.67),
    ],
    'Returns zero if not adjusted' => [
        'regularRepayment' => new Money(1_000),
        'isRegularRepaymentAdjusted' => false,
        'monthlyAccountKeepingFee' => new Money(123),
        'expectedRegularRepayment' => new Money(0),
        'expectedMonthlyRepayment' => new Money(2_289.67),
    ],
]);

it('calculates the regular and monthly repayments for a novated lease', function () {
    $value = new LoanDetails(
        productType: ProductType::LeaseNovatedLease,
        priceOfPurchases: new Money(20_000.00),
        cashDepositOfPurchases: new Money(),
        tradeInOfPurchases: new Money(),
        payoutOfPurchases: new Money(),
        priceOfFinancedPolicies: new Money(0),
        gstOfCommercialInvestmentProperties: new Money(),
        stampDutyOfCommercialInvestmentProperties: new Money(),
        requestedLoanAmount: new Money(20_000.00),
        ppsrFeeFinanced: false,
        riskFeeFinanced: false,
        originationFeeFinanced: false,
        establishmentFeeFinanced: false,
        otherBankFeesFinanced: false,
        ppsrFee: new Money(),
        riskFee: new Money(),
        originationFee: new Money(),
        establishmentFee: new Money(),
        otherBankFees: new Money(),
        paymentFrequency: Frequency::monthly(),
        paymentTerm: 60,
        baseRate: 0,
        loanRate: 0,
        paymentTerms: PaymentTerm::inArrears(),
        settlementDate: null,
        balloonMethod: FinancialMethod::Dollar,
        balloonAmount: new Money(1_000.00),
        balloonPercentage: 0,
        brokerageMethod: FinancialMethod::Dollar,
        brokerageAmountIncGst: new Money(100.00),
        brokeragePercentageIncGst: BigDecimal::zero(),
        isGstExempt: false,
        gstFreeAmount: new Money(),
        isCarLoan: false,
        lctApplies: false,
        isFuelEfficient: false,
        itcApplies: false,
        monthlyAccountKeepingFee: new Money(100.00),
        regularRepayment: new Money(364.44),
        isRegularRepaymentAdjusted: false,
        isEffectiveRateAdjusted: false,
        lender: null,
        lenderRebate: new Money(),
    );

    expect($value->monthlyRepayment()->toFloat())->toBe(500.88);
});

it('calculates the lender rebate from the loan', function (ProductType $productType, float $expected) {
    $loan = Loan::factory()->withApplication()->create([
        'product_type' => $productType,
        'actual_lender_rebate' => 123.45,
    ]);

    expect(LoanDetails::fromApplication($loan->application)->lenderRebate())
        ->toFloat()->toBe($expected);
})->with([
    [
        'productType' => ProductType::ChattelMortgageSSA,
        'expected' => 123.45,
    ],
    [
        'productType' => ProductType::ConsumerLoan,
        'expected' => 123.45,
    ],
    [
        'productType' => ProductType::LeaseNovatedLease,
        'expected' => 123.45,
    ],
    [
        'productType' => ProductType::RentalOperatingLease,
        'expected' => 123.45,
    ],
    [
        'productType' => ProductType::PersonalLoan,
        'expected' => 0.0,
    ],
]);

it('calculates the financed policies for loans', function (ProductType $productType, float $expected) {
    $loan = Loan::factory()->withApplication()->create([
        'product_type' => $productType,
    ]);

    $loan->application->purchases()->save(Purchase::factory()->create([
        'kind_id' => Kinds\Purchase::warranty(),
        'is_financed' => true,
        'purchase_price' => 123.45,
    ]));

    expect(LoanDetails::fromApplication($loan->application)->financedPolicies())
        ->toFloat()->toBe($expected);
})->with([
    [
        'productType' => ProductType::RentalOperatingLease,
        'expected' => 123.45,
    ],
    [
        'productType' => ProductType::PersonalLoan,
        'expected' => 0.0,
    ],
]);

it('calculates brokerage percentages for loans', function () {
    $loan = Loan::factory()->withApplication()->create([
        'brokerage_method' => FinancialMethod::Percentage,
        'brokerage_gst_method' => GstMethod::ExGst,
        'brokerage_percentage' => 2.75,
        'actual_broker_commission_inc_gst' => 1_536.7,
    ]);

    expect(LoanDetails::fromApplication($loan->application)->brokerageExGst())
        ->percentage->toFloat()->toBe(0.025)
        ->asPercent()->toFloat()->toBe(2.5);
});

it('calculates the security totals for investment commercial property', function () {
    $value = tap(loanDetails(), function ($dto) {
        $dto->productType = ProductType::InvestmentCommercialProperty;
        $dto->priceOfPurchases = new Money(100_000);
        $dto->requestedLoanAmount = new Money(110_000);
        $dto->cashDepositOfPurchases = new Money(1_000);
        $dto->tradeInOfPurchases = new Money(2_000);
        $dto->payoutOfPurchases = new Money(4_000);
    });

    expect($value)
        ->amountRequired()->toFloat()->toBe(101_000.00)
        ->cashDeposit()->toFloat()->toBe(1_000.00)
        ->tradeIn()->toFloat()->toBe(2_000.00)
        ->payout()->toFloat()->toBe(4_000.00);
});

it('includes GST and stamp duty in the amount required for a secured loan', function () {
    $value = tap(loanDetails(), function ($dto) {
        $dto->productType = ProductType::ChattelMortgageSSA;
        $dto->priceOfPurchases = new Money(100_000);
        $dto->cashDepositOfPurchases = new Money();
        $dto->tradeInOfPurchases = new Money();
        $dto->payoutOfPurchases = new Money();
        $dto->gstOfCommercialInvestmentProperties = new Money(10_000);
        $dto->stampDutyOfCommercialInvestmentProperties = new Money(5_000);
    });

    expect($value->amountRequired()->toFloat())->toBe(115_000.00);
});

it('does not include GST and stamp duty in the amount required for an unsecured loan', function () {
    $value = tap(loanDetails(), function ($dto) {
        $dto->productType = ProductType::BusinessFunding;
        $dto->requestedLoanAmount = new Money(200_000);
        $dto->gstOfCommercialInvestmentProperties = new Money(10_000);
        $dto->stampDutyOfCommercialInvestmentProperties = new Money(5_000);
    });

    expect($value->amountRequired()->toFloat())->toBe(200_000.00);
});

it('includes GST and stamp duty in the amount required for investment commercial property', function () {
    $value = tap(loanDetails(), function ($dto) {
        $dto->productType = ProductType::InvestmentCommercialProperty;
        $dto->priceOfPurchases = new Money(500_000);
        $dto->cashDepositOfPurchases = new Money(50_000);
        $dto->tradeInOfPurchases = new Money();
        $dto->payoutOfPurchases = new Money();
        $dto->gstOfCommercialInvestmentProperties = new Money(50_000);
        $dto->stampDutyOfCommercialInvestmentProperties = new Money(25_000);
    });

    expect($value->amountRequired()->toFloat())->toBe(525_000.00);
});

it('calculates the lender rebate for investment commercial property', function () {
    $loan = Loan::factory()->withApplication()->create([
        'product_type' => ProductType::InvestmentCommercialProperty,
        'actual_lender_rebate' => 123.45,
    ]);

    expect(LoanDetails::fromApplication($loan->application)->lenderRebate())
        ->toFloat()->toBe(123.45);
});
