<?php

use App\Enablement\Enums\BrokerageMethod;
use App\Enums\Applications\ProductType;
use App\Enums\FinancialMethod;
use App\Enums\LoanTerm;
use App\Models\Application\Application;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\PaymentTerm;
use App\Nodifi\Enum\Values\PersonalLoanReason;
use App\Nodifi\Enum\Values\SaleType;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    Date::setTestNow('2026-03-04');

    $this->data = [
        'productType' => ProductType::BusinessFunding->value,
        'lender' => '1',
        'loanReference' => 'A-01234567',
        'paymentTerm' => LoanTerm::TERM_48_MONTHS->value,
        'balloon' => [
            'amount' => 1000,
            'percentage' => 10.0,
            'method' => FinancialMethod::Percentage,
        ],
        'loanRate' => 2.50,
        'baseRate' => 1.75,
        'brokerage' => [
            'amountIncGst' => 0,
            'percentageExGst' => 0,
            'amountExGst' => 1000,
            'method' => BrokerageMethod::ExGstDollar->value,
        ],
        'paymentFrequency' => Frequency::monthly()->value,
        'paymentTerms' => PaymentTerm::inArrears()->value,
        'monthlyRepayment' => 1768.50,
        'monthlyAccountFees' => 3000,
        'lenderNotes' => 'This is a lender notes',
        'settlementDate' => '2027-01-01',
        'requiredLoanAmount' => 32_000.12,
        'isGstExempt' => false,
        'gstFreeAmount' => '0',
        'isCarLoan' => false,
        'lctApplies' => false,
        'isFuelEfficient' => false,
        'feeRequirements' => [
            'saleType' => SaleType::dealer()->value,
            'personalLoanReason' => PersonalLoanReason::education()->value,
            'originationFee' => 2000,
            'originationFeeFinanced' => true,
            'lenderRebate' => 500,
            'establishmentFee' => 1400,
            'establishmentFeeFinanced' => true,
            'riskFee' => 1800,
            'riskFeeFinanced' => false,
            'ppsrFee' => 1100,
            'ppsrFeeFinanced' => true,
            'otherBankFees' => 2500,
            'otherBankFeesFinanced' => false,
        ],
    ];
});

it('returns the correct data structure for a loan', function () {
    $application = Application::factory()->commercialEntity()->create([
        'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
    ]);

    Passport::actingAs($actor);

    postJson(
        uri: route(
            name: 'api.v2.applications.enablement.loan-details.calculate',
            parameters: ['application' => $application->guid]
        ),
        data: $this->data,
    )
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->productType->toBe(ProductType::BusinessFunding->value)
            ->amountRequired->value->toBe('32000.12')
            ->amountFinanced->value->toBe('36500.12')
            ->totalFinancedFees->value->toBe('4500.00')
            ->totalUpfrontFees->value->toBe('4300.00')
            ->maturityDate->toBe('2031-01-01')
            ->balloon->method->toBe(FinancialMethod::Percentage->value)
            ->balloon->amount->value->toBe('3200.01')
            ->balloon->percentage->toBe(10)
            ->brokerageMethod->toBe(BrokerageMethod::ExGstDollar->value)
            ->brokerageIncGst->method->toBe(FinancialMethod::Dollar->value)
            ->brokerageIncGst->amount->value->toBe('1100.00')
            ->brokerageIncGst->percentage->toBe(3.44)
            ->brokerageExGst->method->toBe(FinancialMethod::Dollar->value)
            ->brokerageExGst->amount->value->toBe('1000.00')
            ->brokerageExGst->percentage->toBe(3.12)
        );
});
