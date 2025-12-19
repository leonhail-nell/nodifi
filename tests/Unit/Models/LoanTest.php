<?php

declare(strict_types=1);

use App\Enums\Applications\ProductType;
use App\Enums\FinancialMethod;
use App\Enums\GstMethod;
use App\Enums\YesNo;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Lender;
use App\Models\Application\LenderQuoteAlgorithm;
use App\Models\Application\Loan;
use App\Models\Application\Part;
use App\Models\Application\Person;
use App\Models\Application\Purchase;
use App\Nodifi\DataTransferObjects\LenderSubmissionFields;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\LenderSubmissionType;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Enum\Values\PaymentTerm;
use App\Nodifi\Enum\Values\PersonalLoanReason;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('identifies secured loans', function (string $loanType): void {
    $loan = Loan::make([
        'loan_type' => $loanType,
    ]);

    $this->assertTrue($loan->isSecured());
    $this->assertFalse($loan->isUnsecured());
})->with('loanTypeProvider');

it('identifies unsecured loans', function (): void {
    $loan = Loan::make([
        'loan_type' => 'Unsecured',
    ]);

    $this->assertTrue($loan->isUnsecured());
    $this->assertFalse($loan->isSecured());
});

it('identifies commercial loans', function (): void {
    tap(Loan::factory()->commercialEntity()->make(), function (Loan $loan) {
        $this->assertTrue($loan->isCommercial());
        $this->assertFalse($loan->isConsumer());
    });
});

it('identifies consumer loans', function (): void {
    tap(Loan::factory()->consumerIndividual()->make(), function (Loan $loan) {
        $this->assertTrue($loan->isConsumer());
        $this->assertFalse($loan->isCommercial());
    });
});

it('correctly identifies quote fields for assister submission', function (): void {
    /** @var \App\Models\Application\Application */
    $application = Application::factory()->targetAssister()->consumerIndividual()->create();

    tap($application->loan->lender_submission_fields, function (LenderSubmissionFields $fields) {
        $this->assertEquals(Money::make(2000), $fields->balloon);
        $this->assertEquals(Money::make(1654), $fields->brokerCommissionIncGst);
        $this->assertEquals(Money::make(990), $fields->brokerFee);
        $this->assertEquals(Money::make(29000), $fields->monthlyPayments);
        $this->assertEquals(Money::make(65296), $fields->requiredLoanAmount);
        $this->assertEquals(Money::make(66409), $fields->totalAmountFinanced);

        $this->assertSame(60, $fields->termMonths);
        $this->assertSame(5, $fields->termYears());

        EnumAssertions::assertSameEnum(PaymentTerm::inArrears(), $fields->paymentTerms);
        EnumAssertions::assertSameEnum(LenderSubmissionType::actual(), $fields->type);
        EnumAssertions::assertSameEnum(Frequency::monthly(), $fields->paymentFrequency);
    });
});

it('correctly identifies quote fields for direct submission', function (): void {
    /** @var \App\Models\Application\Application */
    $application = Application::factory()->targetLender()->consumerIndividual()->create();

    tap($application->loan->lender_submission_fields, function (LenderSubmissionFields $fields) {
        $this->assertEquals(Money::make(2000), $fields->balloon);
        $this->assertEquals(Money::make(1654), $fields->brokerCommissionIncGst);
        $this->assertEquals(Money::make(990), $fields->brokerFee);
        $this->assertEquals(Money::make(29000), $fields->monthlyPayments);
        $this->assertEquals(Money::make(65296), $fields->requiredLoanAmount);
        $this->assertEquals(Money::make(66409), $fields->totalAmountFinanced);

        $this->assertSame(60, $fields->termMonths);
        $this->assertSame(5, $fields->termYears());

        EnumAssertions::assertSameEnum(PaymentTerm::inArrears(), $fields->paymentTerms);
        EnumAssertions::assertSameEnum(LenderSubmissionType::quoted(), $fields->type);
        EnumAssertions::assertSameEnum(Frequency::monthly(), $fields->paymentFrequency);
    });
});

it('sets default value for payment terms', function (): void {
    /** @var \App\Models\Application\Application */
    $application = Application::factory()->targetLender()->consumerIndividual()->create();

    $application->loan()->update([
        'requested_payment_terms' => null,
    ]);

    $this->assertNull($application->loan->requested_payment_terms);

    tap($application->loan->lender_submission_fields, function (LenderSubmissionFields $fields) {
        EnumAssertions::assertSameEnum(PaymentTerm::inArrears(), $fields->paymentTerms);
    });
});

it('handles fallback of total amount financed', function (?int $actualTotalAmountFinanced, int $expected): void {
    /** @var \App\Models\Application\Loan */
    $loan = Loan::factory()->withApplication()->createQuietly([
        'actual_total_amount_financed' => $actualTotalAmountFinanced,
        'actual_required_loan_amount' => 1000,
        'actual_ppsr_fee' => 100,
        'actual_risk_fee' => 100,
        'actual_broker_fee' => 100,
        'actual_bank_fees' => 100,
        'actual_other_bank_fees' => 100,
    ]);

    $this->assertEquals(Money::make($expected), $loan->lender_submission_fields->totalAmountFinanced);
})->with('totalAmountFinancedProvider');

it('identifies a commercial loan', function (): void {
    $this->assertTrue(
        Loan::factory()->make([
            'finance_for_business_purposes' => 'Yes',
        ])->isCommercial()
    );

    $this->assertFalse(
        Loan::factory()->make([
            'finance_for_business_purposes' => 'No',
        ])->isCommercial()
    );

    $this->assertFalse(
        Loan::factory()->make([
            'finance_for_business_purposes' => null,
        ])->isCommercial()
    );
});

it('identifies a consumer loan', function (): void {
    $this->assertTrue(
        Loan::factory()->make([
            'finance_for_business_purposes' => 'No',
        ])->isConsumer()
    );

    $this->assertFalse(
        Loan::factory()->make([
            'finance_for_business_purposes' => 'Yes',
        ])->isConsumer()
    );

    $this->assertTrue(
        Loan::factory()->make([
            'finance_for_business_purposes' => null,
        ])->isConsumer()
    );
});

it('updates actual lender when assister application actual lender quote algorithm slug changes', function () {
    LenderQuoteAlgorithm::factory()->for(Lender::factory(['slug' => 'test-lender']))->create([
        'slug' => 'nod-asset-testing',
    ]);

    $loan = Loan::factory()
        ->for(Application::factory()->targetAssister())
        ->create([
            'selected_lender_quote_algorithm_slug' => null,
            'actual_lender_quote_algorithm_slug' => null,
        ]);

    $loan->update(['actual_lender_quote_algorithm_slug' => 'nod-asset-testing']);

    $this->assertTrue($loan->fresh()->actualLender->is(Lender::firstWhere('slug', 'test-lender')));
});

it('updates actual lender when lender application selected lender quote algorithm slug changes', function () {
    LenderQuoteAlgorithm::factory()->for(Lender::factory(['slug' => 'test-lender']))->create([
        'slug' => 'nod-asset-testing',
    ]);

    $loan = Loan::factory()
        ->for(Application::factory()->targetLender())
        ->create([
            'selected_lender_quote_algorithm_slug' => null,
        ]);

    $loan->update(['selected_lender_quote_algorithm_slug' => 'nod-asset-testing']);

    $this->assertTrue($loan->fresh()->actualLender->is(Lender::firstWhere('slug', 'test-lender')));
});

it('sets actual lender null when actual lender quote algorithm is null for assister application', function () {
    $loan = Loan::factory()
        ->for(Application::factory()->targetAssister())
        ->create([
            'selected_lender_quote_algorithm_slug' => null,
            'actual_lender_quote_algorithm_slug' => 'nod-asset-testing',
        ]);

    $loan->update(['actual_lender_quote_algorithm_slug' => null]);

    $this->assertNull($loan->fresh()->actualLender);
});

it('sets actual lender null when actual lender quote algorithm is null for lender application', function () {
    $loan = Loan::factory()
        ->for(Application::factory()->targetLender())
        ->create([
            'selected_lender_quote_algorithm_slug' => 'nod-asset-testing',
        ]);

    $loan->update(['selected_lender_quote_algorithm_slug' => null]);

    $this->assertNull($loan->fresh()->actualLender);
});

it('correctly identifies loan purpose', function (
    callable $loanType,
    callable $personalLoanReason,
    ?string $expected,
): void {
    $loan = Loan::make([
        'loan_type' => (string) $loanType(),
        'personal_loan_reason' => (string) $personalLoanReason(),
    ]);

    $this->assertSame($expected, (string) $loan->loan_purpose);
})->with('loanPurposeProvider');

it('updates actual naf if related fields are updated', function () {
    $loan = Loan::factory()->for(Application::factory())->create([
        'actual_required_loan_amount' => 40000,
        'actual_ppsr_fee' => 250,
        'actual_risk_fee' => 100,
        'actual_broker_fee' => 125,
        'actual_bank_fees' => 200,
        'actual_total_amount_financed' => 40675,
    ]);

    $this->assertSame(40675.0, $loan->actual_total_amount_financed);

    $loan->update([
        'actual_ppsr_fee' => 500,
    ]);

    $this->assertSame(40925.0, $loan->fresh()->actual_total_amount_financed);
});

it('checks for a consolidated group when there is one', function () {
    $loan = Loan::factory()->for(Application::factory())->create();

    expect($loan)
        ->consolidated_group_name->toBe('')
        ->hasConsolidatedGroup()->toBeFalse();

    AddApplicationPart::make($loan->application)
        ->add(Person::factory()->create())
        ->toLoan()
        ->as(Kinds\Part::applicant())
        ->save();

    expect($loan)
        ->consolidated_group_name->toBe('')
        ->hasConsolidatedGroup()->toBeFalse();

    $loan->refresh()->consolidated_group_name = 'This should not be returned.';

    expect($loan)
        ->consolidated_group_name->toBe('')
        ->hasConsolidatedGroup()->toBeFalse();

    AddApplicationPart::make($loan->application)
        ->add(Business::factory()->create())
        ->toLoan()
        ->as(Kinds\Part::specialPurposeVehicle())
        ->save();

    $loan->refresh()->consolidated_group_name = 'My Consolidated Group';

    expect($loan)
        ->hasConsolidatedGroup()->toBeTrue()
        ->consolidated_group_name->toBe('My Consolidated Group')
        ->childParts->first()->metadata->consolidatedGroupName->toBe('My Consolidated Group');

    expect($loan->refresh())
        ->hasConsolidatedGroup()->toBeTrue()
        ->consolidated_group_name->toBe('My Consolidated Group')
        ->childParts->first()->metadata->consolidatedGroupName->toBe('My Consolidated Group');
});

it('correctly gets total commissions', function () {
    $loan = Loan::factory()->for(Application::factory())->create([
        'actual_broker_commission_inc_gst' => 5673.23,
        'actual_broker_fee' => 1000,
    ]);

    expect($loan->total_commissions->toDecimal())
        ->toEqual(6673.23);
});

it('updates total commissions if related fields are updated', function () {
    $loan = Loan::factory()->for(Application::factory())->create([
        'actual_broker_commission_inc_gst' => 5673.23,
        'actual_broker_fee' => 1000,
    ]);

    expect($loan->total_commissions->toDecimal())
        ->toEqual(6673.23);

    $loan->update([
        'actual_broker_fee' => 1500,
    ]);

    expect($loan->refresh()->total_commissions->toDecimal())
        ->toEqual(7173.23);
});

it('adds amount to total_naf if _financed field is true', function () {
    $loan = Loan::factory()->withApplication()->create([
        'actual_required_loan_amount' => 200,
        'actual_broker_fee' => 50,
        'actual_bank_fees' => 50,
        'risk_fee_financed' => true,
        'actual_risk_fee' => 60,
        'ppsr_fee_financed' => true,
        'actual_ppsr_fee' => 60,
    ]);

    expect($loan->total_naf)->toBe(420.00);
});

it('will not add field amount to total_amount_financed if _financed field is false', function () {
    $loan = Loan::factory()->withApplication()->create([
        'actual_required_loan_amount' => 200,
        'actual_broker_fee' => 50,
        'actual_bank_fees' => 50,
        'risk_fee_financed' => false,
        'actual_risk_fee' => 60,
        'ppsr_fee_financed' => false,
        'actual_ppsr_fee' => 60,
    ]);

    expect($loan->total_naf)->toBe(300.00);
});

it('sets actual lender to actual lender quote algorithm when selected lender quote algorithm is null for lender application', function () {
    LenderQuoteAlgorithm::factory()->for(Lender::factory(['slug' => 'test-lender']))->create([
        'slug' => 'nod-asset-testing',
    ]);

    $loan = Loan::factory()
        ->for(Application::factory()->targetLender())
        ->create([
            'selected_lender_quote_algorithm_slug' => null,
            'actual_lender_quote_algorithm_slug' => null,
        ]);

    $loan->update(['actual_lender_quote_algorithm_slug' => 'nod-asset-testing']);

    $this->assertTrue($loan->fresh()->actualLender->is(Lender::firstWhere('slug', 'test-lender')));
});

it('sets actual lender to selected lender quote algorithm when actual lender quote algorithm is null for assister application', function () {
    LenderQuoteAlgorithm::factory()->for(Lender::factory(['slug' => 'test-lender']))->create([
        'slug' => 'nod-asset-testing',
    ]);

    $loan = Loan::factory()
        ->for(Application::factory()->targetAssister())
        ->create([
            'selected_lender_quote_algorithm_slug' => null,
            'actual_lender_quote_algorithm_slug' => null,
        ]);

    $loan->update(['selected_lender_quote_algorithm_slug' => 'nod-asset-testing']);

    $this->assertTrue($loan->fresh()->actualLender->is(Lender::firstWhere('slug', 'test-lender')));
});

it('returns the actual lender name', function () {
    $loan = Loan::factory()->capital()->create([
        'other_lender_name' => 'foo',
    ]);

    expect($loan->lender_name)->toBe('Capital');
});

it('falls back to the other lender name if the lender is other', function () {
    $loan = Loan::factory()->otherLender()->create([
        'other_lender_name' => 'foo',
    ]);

    expect($loan->lender_name)->toBe('foo');
});

it('falls back to the other lender name if there is no actual lender', function () {
    $loan = Loan::factory()->create([
        'other_lender_name' => 'foo',
    ]);

    expect($loan->lender_name)->toBe('foo');
});

it('calculates the brokerage net percentage of the loan amount', function () {
    $loan = Loan::factory()->create([
        'actual_required_loan_amount' => 10000.0,
        'actual_broker_commission_inc_gst' => 110.0,
    ]);

    expect($loan->brokerage_net_percentage->__toString())->toBe('1.00');
});

it('does not implode the universe when it divides by zero for the brokerage net percentage', function () {
    $loan = Loan::factory()->create([
        'actual_required_loan_amount' => 0.0,
        'actual_broker_commission_inc_gst' => 100.0,
    ]);

    expect($loan->brokerage_net_percentage->__toString())->toBe('0.00');
});

it('can convert between term in months and term in payments', function (
    ?int $termMonths,
    ?int $termPayments,
    ?Frequency $frequency,
    ?int $expectedTermMonths,
    int $expectedTermPayments,
    float $expectedTermPartialMonths,
) {
    $loan = Loan::factory()->create([
        'actual_payment_frequency' => $frequency?->value,
        'actual_term_months' => $termMonths,
        'actual_term_payments' => $termPayments,
    ]);

    expect($loan->actual_term_payments)->toBe($expectedTermPayments);
    expect($loan->actual_term_months)->toBe($expectedTermMonths);
    expect($loan->actual_term_partial_months)->toBe($expectedTermPartialMonths);
})->with([
    'All values set' => [
        7, // termMonths
        14, // termPayments
        fn () => Frequency::fortnightly(), // frequency
        7, // expectedTermMonths
        14, // expectedTermPayments
        6.5, // expetcedTermPartialMonths
    ],
    'null payment frequency' => [
        7, // termMonths
        14, // termPayments
        null, // frequency
        7, // expectedTermMonths
        14, // expectedTermPayments
        14.0, // expetcedTermPartialMonths
    ],
    'null term in months' => [
        null, // termMonths
        14, // termPayments
        fn () => Frequency::fortnightly(), // frequency
        null, // expectedTermMonths
        14, // expectedTermPayments
        6.5, // expetcedTermPartialMonths
    ],
    'null term in payments' => [
        7, // termMonths
        null, // termPayments
        fn () => Frequency::fortnightly(), // frequency
        7, // expectedTermMonths
        15, // expectedTermPayments
        6.9, // expetcedTermPartialMonths
    ],
    'all nulls' => [
        null, // termMonths
        null, // termPayments
        fn () => Frequency::fortnightly(), // frequency
        null, // expectedTermMonths
        130, // expectedTermPayments
        60.0, // expetcedTermPartialMonths
    ],
    'small value' => [
        1, // termMonths
        1, // termPayments
        fn () => Frequency::daily(), // frequency
        1, // expectedTermMonths
        1, // expectedTermPayments
        0.0, // expetcedTermPartialMonths
    ],
    'small null value' => [
        1, // termMonths
        null, // termPayments
        fn () => Frequency::daily(), // frequency
        1, // expectedTermMonths
        30, // expectedTermPayments
        1.0, // expetcedTermPartialMonths
    ],
    'large value' => [
        360, // termMonths
        30, // termPayments
        fn () => Frequency::annual(), // frequency
        360, // expectedTermMonths
        30, // expectedTermPayments
        360.0, // expetcedTermPartialMonths
    ],
    'large value with decimal' => [
        340, // termMonths
        28, // termPayments
        fn () => Frequency::annual(), // frequency
        340, // expectedTermMonths
        28, // expectedTermPayments
        336.0, // expetcedTermPartialMonths
    ],
    'large null value' => [
        360, // termMonths
        null, // termPayments
        fn () => Frequency::annual(), // frequency
        360, // expectedTermMonths
        30, // expectedTermPayments
        360.0, // expetcedTermPartialMonths
    ],
]);

it('returns valid balloons', function (
    ?float $amount,
    ?float $percentage,
    FinancialMethod $method,
    ?float $expectedAmount,
    ?float $expectedPercentage,
    FinancialMethod $expectedMethod,
) {
    expect(Loan::factory()->withApplication()->create([
        'product_type' => ProductType::PersonalLoan,
        'actual_required_loan_amount' => 1_000,
        'actual_balloon' => $amount,
        'balloon_percentage' => $percentage,
        'balloon_method' => $method,
    ])->balloon)
        ->amount->toFloat()->toBe($expectedAmount)
        ->asPercent()->toFloat()->toBe($expectedPercentage)
        ->method->toBe($expectedMethod);
})->with([
    'Valid amount' => [
        1_00, // amount
        123.4, // percentage,
        FinancialMethod::Dollar, // method
        1_00, // expectedAmount
        10.0, // expectedPercentage,
        FinancialMethod::Dollar, // expetcedMethod
    ],
    'Valid percentage' => [
        1_000_123, // amount
        12.5, // percentage,
        FinancialMethod::Percentage, // method
        125, // expectedAmount
        12.5, // expectedPercentage,
        FinancialMethod::Percentage, // expetcedMethod
    ],
    'nulls' => [
        null, // amount
        null, // percentage,
        FinancialMethod::Percentage, // method
        0, // expectedAmount
        0, // expectedPercentage,
        FinancialMethod::Percentage, // expetcedMethod
    ],
]);

it('calculates brokerage from brokerage fields', function (
    ?float $brokerageAmountIncGst,
    ?float $brokeragePercentageIncGst,
    FinancialMethod $brokerageMethod,
    GstMethod $brokerageGstMethod,
    ?float $loanAmount,
    float $expectedBrokerageAmountExGst,
    float $expectedBrokeragePercentageExGst,
    float $expectedBrokerageAmountIncGst,
    float $expectedBrokeragePercentageIncGst,
) {
    /** @var \App\Models\Application\Loan $loan */
    $loan = Loan::factory()->withApplication()->create([
        'product_type' => ProductType::PersonalLoan,
        'actual_required_loan_amount' => $loanAmount,
        'actual_broker_commission_inc_gst' => $brokerageAmountIncGst,
        'brokerage_percentage' => $brokeragePercentageIncGst,
        'brokerage_method' => $brokerageMethod,
        'brokerage_gst_method' => $brokerageGstMethod,
    ]);

    expect($loan->brokerage_ex_gst)
        ->amount->toFloat()->toBe($expectedBrokerageAmountExGst)
        ->asPercent()->toFloat()->toBe($expectedBrokeragePercentageExGst);

    expect($loan->brokerage_inc_gst)
        ->amount->toFloat()->toBe($expectedBrokerageAmountIncGst)
        ->asPercent()->toFloat()->toBe($expectedBrokeragePercentageIncGst);
})->with([
    '$ Inc GST' => [
        'brokerageAmountIncGst' => 11_000,
        'brokeragePercentageIncGst' => 12.34,
        'brokerageMethod' => FinancialMethod::Dollar,
        'brokerageGstMethod' => GstMethod::IncGst,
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
        'brokerageGstMethod' => GstMethod::IncGst,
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
        'brokerageGstMethod' => GstMethod::ExGst,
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
        'brokerageGstMethod' => GstMethod::ExGst,
        'loanAmount' => 100_000,
        'expectedBrokerageAmountExGst' => 10_000,
        'expectedBrokeragePercentageExGst' => 10,
        'expectedBrokerageAmountIncGst' => 11_000,
        'expectedBrokeragePercentageIncGst' => 11,
    ],
    'Nulls $ Inc Gst' => [
        'brokerageAmountIncGst' => null,
        'brokeragePercentageIncGst' => null,
        'brokerageMethod' => FinancialMethod::Dollar,
        'brokerageGstMethod' => GstMethod::IncGst,
        'loanAmount' => null,
        'expectedBrokerageAmountExGst' => 0,
        'expectedBrokeragePercentageExGst' => 0,
        'expectedBrokerageAmountIncGst' => 0,
        'expectedBrokeragePercentageIncGst' => 0,
    ],
    'Nulls % Ex Gst' => [
        'brokerageAmountIncGst' => null,
        'brokeragePercentageIncGst' => null,
        'brokerageMethod' => FinancialMethod::Percentage,
        'brokerageGstMethod' => GstMethod::ExGst,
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
        'brokerageGstMethod' => GstMethod::IncGst,
        'loanAmount' => 100_000,
        'expectedBrokerageAmountExGst' => 9090.91,
        'expectedBrokeragePercentageExGst' => 9.09,
        'expectedBrokerageAmountIncGst' => 10_000,
        'expectedBrokeragePercentageIncGst' => 10,
    ],
]);

it('identifies the product type supported by policy purchases', function (
    ?ProductType $productType,
    bool $expected,
) {
    $loan = Loan::factory()->withApplication()->create([
        'product_type' => $productType,
    ]);

    expect($loan->isPolicyProductType())->toBe($expected);
})->with([
    'Supported Product Type' => [fn () => ProductType::ConsumerLoan, true],
    'Unsupported Product Type' => [fn () => ProductType::PersonalLoan, false],
    'Null Product Type' => [fn () => null, false],
]);

it('calculates a maturity date', function () {
    /** @var \App\Models\Application\Loan $loan */
    $loan = Loan::factory()->withApplication(
        Application::create([
            'settlement_date' => '2025-04-14',
        ])
    )->create([
        'actual_payment_terms' => PaymentTerm::inArrears(),
        'actual_payment_frequency' => Frequency::weekly(),
        'actual_term_payments' => 2,
    ]);

    $loan->application->update([
        'status' => ApplicationStatus::closedWon(),
    ]);

    expect($loan->maturity_date?->toDateString())
        ->toBe('2025-04-28');
});

it('calculates a final date when early payout is not set', function () {
    /** @var \App\Models\Application\Loan $loan */
    $loan = Loan::factory()->withApplication(Application::create())->create([
        'estimated_settlement' => '2025-04-14',
        'actual_payment_frequency' => Frequency::monthly(),
        'actual_term_payments' => 60,
        'actual_payment_terms' => PaymentTerm::inAdvance(),
    ]);

    expect($loan->final_date?->toDateString())
        ->toBe('2030-03-14');
});

it('calculates a final date when early payout is set', function () {
    /** @var \App\Models\Application\Loan $loan */
    $loan = Loan::factory()->withApplication(Application::create([
        'actual_early_payout_date' => '2026-11-28',
    ]))->create([
        'estimated_settlement' => '2025-04-14',
        'actual_payment_frequency' => Frequency::monthly(),
        'actual_term_payments' => 60,
        'actual_payment_terms' => PaymentTerm::inArrears(),
    ]);

    expect($loan->final_date?->toDateString())
        ->toBe('2026-11-28');
});

it('defaults the payment terms if not set', function (YesNo $financeForBusinessPurposes, PaymentTerm $expectedPaymentTerm) {
    /** @var \App\Models\Application\Loan $loan */
    $loan = Loan::factory()->create([
        'actual_payment_terms' => null,
        'finance_for_business_purposes' => $financeForBusinessPurposes->value,
    ]);

    expect($loan->actual_payment_terms)->toBe($expectedPaymentTerm->value);
})->with([
    'for consumer applications' => [fn () => YesNo::No, fn () => PaymentTerm::inArrears()],
    'for business applications' => [fn () => YesNo::Yes, fn () => PaymentTerm::inAdvance()],
]);

it('formats a loan term', function (?Frequency $frequency, int $termMonths, int $termPayments, string $expected) {
    /** @var \App\Models\Application\Loan $loan */
    $loan = Loan::factory()->create([
        'actual_payment_frequency' => $frequency?->value,
        'actual_term_months' => $termMonths,
        'actual_term_payments' => $termPayments,
    ]);

    expect($loan->loan_term)->toBe($expected);
})->with([
    'will show months' => [
        fn () => Frequency::fortnightly(), // frequency
        7, // expectedTermMonths
        14, // expectedTermPayments
        '14 Fortnights (7 Months)',
    ],
    'will not show if already monthly' => [
        fn () => Frequency::monthly(), // frequency
        7, // expectedTermMonths
        7, // expectedTermPayments
        '7 Months',
    ],
    'will not show if structured payments' => [
        fn () => Frequency::structured(), // frequency
        7, // expectedTermMonths
        7, // expectedTermPayments
        '7 Months',
    ],
    'defaults to monthly if frequency not set' => [
        fn () => null, // frequency
        7, // expectedTermMonths
        7, // expectedTermPayments
        '7 Months',
    ],
]);

it('formats secured loan description correctly', function (?array $purchases, string $description) {
    /** @var \App\Models\Application\Loan $loan */
    $loan = Loan::factory()
        ->secured()
        ->withApplication($application = Application::create())
        ->create();

    if ($purchases) {
        $application->purchases()->saveMany($purchases);
    }

    expect($loan->description)->toBe($description);
})->with([
    'no purchases' => [
        fn () => null,
        '',
    ],
    'empty purchase' => [
        fn () => [Purchase::factory()->create([
            'make' => '',
            'model' => '',
            'year_of_manufacture' => null,
            'variant' => '',
        ])],
        '',
    ],
    'single purchase' => [
        fn () => [Purchase::factory()->create([
            'make' => 'Tesla',
            'model' => 'Model S',
            'year_of_manufacture' => 2023,
            'variant' => 'Long Range',
        ])],
        '2023 Tesla Model S Long Range',
    ],
    'multiple purchases' => [
        fn () => [
            Purchase::factory()->create([
                'make' => 'Tesla',
                'model' => 'Model S',
                'year_of_manufacture' => 2023,
                'variant' => 'Long Range',
            ]),
            Purchase::factory()->create([
                'make' => 'Jeep',
                'model' => 'SRT',
                'year_of_manufacture' => 2020,
                'variant' => 'Trackhawk',
            ]),
        ],
        '2023 Tesla Model S Long Range,2020 Jeep SRT Trackhawk',
    ],
]);

it('formats unsecured loan description correctly', function (?PersonalLoanReason $personalLoanReason, string $description) {
    /** @var \App\Models\Application\Loan $loan */
    $loan = Loan::factory()
        ->unsecured()
        ->withApplication(Application::create())
        ->create([
            'personal_loan_reason' => $personalLoanReason,
        ]);

    expect($loan->description)->toBe($description);
})->with([
    'no personal loan reason' => [
        fn () => null,
        '',
    ],
    'personal loan reason' => [
        fn () => PersonalLoanReason::homeImprovements(),
        'Home Improvements',
    ],
]);

it('returns the primary structure of an application', function () {
    $application = Application::factory()->withLoan()->create();

    AddApplicationPart::make($application)
        ->add(Business::factory()->create())
        ->toLoan()
        ->as(Kinds\Part::specialPurposeVehicle())
        ->save();

    $part = AddApplicationPart::make($application)
        ->add(Business::factory()->create())
        ->toLoan()
        ->as(Kinds\Part::applicant())
        ->save();

    AddApplicationPart::make($application)
        ->add(Business::factory()->create())
        ->toLoan()
        ->as(Kinds\Part::guarantor())
        ->save();

    expect($application->loan->primaryStructure()->id)->toBe($part->id);
});

it('returns SPVs on an application', function () {
    $application = Application::factory()->withLoan()->create();

    $part1 = AddApplicationPart::make($application)
        ->add(Business::factory()->create())
        ->toLoan()
        ->as(Kinds\Part::specialPurposeVehicle())
        ->save();

    AddApplicationPart::make($application)
        ->add(Business::factory()->create())
        ->toLoan()
        ->as(Kinds\Part::applicant())
        ->save();

    AddApplicationPart::make($application)
        ->add(Business::factory()->create())
        ->toLoan()
        ->as(Kinds\Part::guarantor())
        ->save();

    $part2 = AddApplicationPart::make($application)
        ->add(Business::factory()->create())
        ->toLoan()
        ->as(Kinds\Part::specialPurposeVehicle())
        ->save();

    expect($application->loan->specialPurposeVehicles())
        ->toContainOnlyInstancesOf(Part::class)
        ->pluck('id')->all()->toEqualCanonicalizing([
            $part1->id,
            $part2->id,
        ]);
});

it('returns guarantors attached to a loan', function () {
    $application = Application::factory()->withLoan()->create();

    // Add some non-guarantor parts first
    AddApplicationPart::make($application)
        ->add(Business::factory()->create())
        ->toLoan()
        ->as(Kinds\Part::applicant())
        ->save();

    AddApplicationPart::make($application)
        ->add(Business::factory()->create())
        ->toLoan()
        ->as(Kinds\Part::specialPurposeVehicle())
        ->save();

    // Add guarantor parts
    $guarantor1Part = AddApplicationPart::make($application)
        ->add($guarantor1 = Business::factory()->create())
        ->toLoan()
        ->as(Kinds\Part::guarantor())
        ->save();

    $guarantor2Part = AddApplicationPart::make($application)
        ->add($guarantor2 = Person::factory()->create())
        ->toLoan()
        ->as(Kinds\Part::guarantor())
        ->save();

    $guarantors = $application->loan->guarantors();

    expect($guarantors)
        ->toHaveCount(2)
        ->toContainOnlyInstancesOf(Part::class);

    expect($guarantors->pluck('child.id')->all())
        ->toEqualCanonicalizing([
            $guarantor1->id,
            $guarantor2->id,
        ]);
});

it('returns empty collection when no guarantors are attached', function () {
    $application = Application::factory()->withLoan()->create();

    // Add some non-guarantor parts
    AddApplicationPart::make($application)
        ->add(Business::factory()->create())
        ->toLoan()
        ->as(Kinds\Part::applicant())
        ->save();

    AddApplicationPart::make($application)
        ->add(Business::factory()->create())
        ->toLoan()
        ->as(Kinds\Part::specialPurposeVehicle())
        ->save();

    expect($application->loan->guarantors())
        ->toBeEmpty();
});

it('returns key contacts attached to a loan', function () {
    $application = Application::factory()->withLoan()->create();

    // Add some non-key-contact parts first
    AddApplicationPart::make($application)
        ->add(Business::factory()->create())
        ->toLoan()
        ->as(Kinds\Part::applicant())
        ->save();

    AddApplicationPart::make($application)
        ->add(Business::factory()->create())
        ->toLoan()
        ->as(Kinds\Part::guarantor())
        ->save();

    // Add key contact parts
    $keyContact1 = AddApplicationPart::make($application)
        ->add($contact1 = Person::factory()->create())
        ->toLoan()
        ->as(Kinds\Part::keyContact())
        ->save();

    $keyContact2 = AddApplicationPart::make($application)
        ->add($contact2 = Person::factory()->create())
        ->toLoan()
        ->as(Kinds\Part::keyContact())
        ->save();

    $keyContacts = $application->loan->keyContacts();

    expect($keyContacts)
        ->toHaveCount(2)
        ->toContainOnlyInstancesOf(Person::class);

    expect($keyContacts->pluck('id')->all())
        ->toEqualCanonicalizing([
            $contact1->id,
            $contact2->id,
        ]);
});

it('returns empty collection when no key contacts are attached', function () {
    $application = Application::factory()->withLoan()->create();

    // Add some non-key-contact parts
    AddApplicationPart::make($application)
        ->add(Business::factory()->create())
        ->toLoan()
        ->as(Kinds\Part::applicant())
        ->save();

    AddApplicationPart::make($application)
        ->add(Business::factory()->create())
        ->toLoan()
        ->as(Kinds\Part::guarantor())
        ->save();

    expect($application->loan->keyContacts())
        ->toBeEmpty();
});

it('returns collection of people root entities which are attached', function () {
    $application = Application::factory()->withLoan()->create();

    AddApplicationPart::make($application)
        ->add(Person::factory()->create())
        ->toLoan()
        ->as(Kinds\Part::applicant())
        ->save();

    AddApplicationPart::make($application)
        ->add(Person::factory()->create())
        ->toLoan()
        ->as(Kinds\Part::specialPurposeVehicle())
        ->save();

    expect($application->loan->peopleRoots())
        ->toHaveCount(2);
});

it('returns empty collection when no applicable root entities are attached', function () {
    $application = Application::factory()->withLoan()->create();

    AddApplicationPart::make($application)
        ->add(Person::factory()->create())
        ->toLoan()
        ->as(Kinds\Part::keyContact())
        ->save();

    AddApplicationPart::make($application)
        ->add(Business::factory()->create())
        ->toLoan()
        ->as(Kinds\Part::applicant())
        ->save();

    expect($application->loan->peopleRoots())
        ->toBeEmpty();
});

it('returns collection of businesses root entities which are attached to the loan', function () {
    $application = Application::factory()->withLoan()->create();

    AddApplicationPart::make($application)
        ->add(Business::factory()->create())
        ->toLoan()
        ->as(Kinds\Part::applicant())
        ->save();

    AddApplicationPart::make($application)
        ->add(Business::factory()->create())
        ->toLoan()
        ->as(Kinds\Part::specialPurposeVehicle())
        ->save();

    expect($application->loan->businessRoots())
        ->toHaveCount(2);
});

it('returns empty collection when no applicable root businesses are attached', function () {
    $application = Application::factory()->withLoan()->create();

    AddApplicationPart::make($application)
        ->add(Person::factory()->create())
        ->toLoan()
        ->as(Kinds\Part::applicant())
        ->save();

    AddApplicationPart::make($application)
        ->add(Person::factory()->create())
        ->toLoan()
        ->as(Kinds\Part::specialPurposeVehicle())
        ->save();

    expect($application->loan->businessRoots())
        ->toBeEmpty();
});

dataset('totalAmountFinancedProvider', function () {
    yield 'null' => [null, 1000];

    yield 'zero' => [0, 1000];

    yield 'set value' => [1500, 1500];
});

dataset('loanTypeProvider', function () {
    yield 'Asset Finance' => ['Asset Finance'];

    yield 'Property Finance' => ['Property Finance'];

    yield 'Novated Lease' => ['Novated Lease'];
});

dataset('loanPurposeProvider', function () {
    yield 'Unsecured with reason' => [
        fn () => LoanType::unsecured(),
        fn () => PersonalLoanReason::education(),
        'Education',
    ];

    yield 'Unsecured without reason' => [
        fn () => LoanType::unsecured(),
        fn () => null,
        '',
    ];

    yield 'Secured with reason' => [
        fn () => LoanType::assetFinance(),
        fn () => PersonalLoanReason::education(),
        'Motor or Leisure Vehicle',
    ];

    yield 'Secured without reason' => [
        fn () => LoanType::assetFinance(),
        fn () => null,
        'Motor or Leisure Vehicle',
    ];
});

dataset('willVoidCpdProvider', function () {
    return [
        'Total amount financed' => [
            ['actual_total_amount_financed' => 40_001],
        ],
        'Establishment fee' => [
            ['quoted_bank_fees' => 200],
        ],
        'Risk fee' => [
            ['quoted_risk_fee' => 125],
        ],
        'PPSR fee' => [
            ['quoted_ppsr_fee' => 150],
        ],
        'Broker commission' => [
            ['quoted_broker_commission_inc_gst' => 350],
        ],
        'Term' => [
            ['quoted_term_months' => 84],
        ],
        'Origination fee' => [
            ['quoted_broker_fee' => 250],
        ],
    ];
});
