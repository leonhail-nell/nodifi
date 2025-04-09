<?php

declare(strict_types=1);

use App\Calculators\StructuredPayments\Controllers\CalculateStructuredPaymentsController;
use App\Calculators\StructuredPayments\Data\Output;
use App\Enums\Applications\ProductType;
use App\Enums\FinancialMethod;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\PaymentTerm;
use Illuminate\Testing\Fluent\AssertableJson;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class)
    ->group('Calculators', 'AmortisationCalculator');

describe(CalculateStructuredPaymentsController::class, function () {
    it('authenticates the structured payments endpoint', function () {
        postJson(route('api.v2.calculators.structured-payments'))
            ->assertUnauthorized();
    });

    it('returns structured payments output data', function () {
        test()->travelTo('2024-07-30');

        Passport::actingAs($this->resolveActor('user'));

        postJson(route('api.v2.calculators.structured-payments', [
            'name' => 'My structured payments',
            'type' => ProductType::ChattelMortgageSSA->value,
            'estimatedSettlementDate' => '2024-07-30',
            'purchaseAmount' => 65_000,
            'paymentTerms' => PaymentTerm::inArrears()->value,
            'loanReason' => 'I need to test things',
            'term' => 60,
            'paymentFrequency' => Frequency::monthly()->value,
            'wholesaleRate' => 8.54,
            'balloon' => [
                'method' => FinancialMethod::Dollar->value,
                'amount' => 10_000,
            ],
            'brokerage' => [
                'method' => FinancialMethod::Dollar->value,
                'amount' => 2_000,
            ],
        ]))
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect($response)
                ->toHaveDataStructure(Output::class)
                ->toMatchSnapshot()
            )
            ->assertJson(fn (AssertableJson $json) => $json
                ->where('effectiveRate', 9.71)
                ->where('effectiveInterestRate', 9.71)
                ->where('totalRepayments.value', '84502.60')
                ->where('totalInterestPayable.value', '19502.60')
                ->where('amountFinancedExBrokerage.value', '65000.00')
                ->where('amountFinancedIncBrokerage.value', '67000.00')
                ->where('totalAmountFinanced.value', '67000.00')
                ->where('regularPayment.value', '1241.71')
                ->where('totalAmountFinancedExBrokerage.value', '65000.00')
                ->where('totalAmountFinancedIncBrokerage.value', '67000.00')
                ->where('repaymentExGst.value', '0.00')
                ->where('repaymentGstAmount.value', '0.00')
                ->where('repaymentTotalIncGst.value', '0.00')
                ->where('totalBalancePayable.value', '0.00')
                ->where('claimableGst.value', '0.00')
                ->where('luxuryCarTax.value', '0.00')
                ->where('nonClaimableGst.value', '0.00')
                ->where('gstAmount.value', '0.00')
                ->where('shouldDisplayRemainingPrincipal', true)
                ->where('financedFees.value', '0.00')
                ->where('upfrontFees.value', '0.00')
                ->has('schedule', 60)
            );
    });

    it('calculates without a balloon or brokerage amount / percentage', function () {
        test()->travelTo('2024-07-30');

        Passport::actingAs($this->resolveActor('user'));

        postJson(route('api.v2.calculators.structured-payments', [
            'name' => 'My structured payments',
            'type' => ProductType::ChattelMortgageSSA->value,
            'estimatedSettlementDate' => '2024-07-30',
            'purchaseAmount' => 65_000,
            'paymentTerms' => PaymentTerm::inArrears()->value,
            'loanReason' => '',
            'term' => 60,
            'paymentFrequency' => Frequency::monthly()->value,
            'wholesaleRate' => 8.54,
            'balloon' => [
                'method' => FinancialMethod::Dollar->value,
                'amount' => '',
                'percentage' => '',
            ],
            'brokerage' => [
                'method' => FinancialMethod::Dollar->value,
                'amount' => '',
                'percentage' => '',
            ],
        ]))
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect($response)
                ->toHaveDataStructure(Output::class)
                ->toMatchSnapshot()
            )
            ->assertJson(fn (AssertableJson $json) => $json
                ->where('effectiveRate', 8.54)
                ->where('effectiveInterestRate', 8.54)
                ->where('totalRepayments.value', '80089.80')
                ->where('totalInterestPayable.value', '15089.80')
                ->where('amountFinancedExBrokerage.value', '65000.00')
                ->where('amountFinancedIncBrokerage.value', '65000.00')
                ->where('totalAmountFinanced.value', '65000.00')
                ->where('regularPayment.value', '1334.83')
                ->where('totalAmountFinancedExBrokerage.value', '65000.00')
                ->where('totalAmountFinancedIncBrokerage.value', '65000.00')
                ->where('repaymentExGst.value', '0.00')
                ->where('repaymentGstAmount.value', '0.00')
                ->where('repaymentTotalIncGst.value', '0.00')
                ->where('totalBalancePayable.value', '0.00')
                ->where('claimableGst.value', '0.00')
                ->where('luxuryCarTax.value', '0.00')
                ->where('nonClaimableGst.value', '0.00')
                ->where('gstAmount.value', '0.00')
                ->where('shouldDisplayRemainingPrincipal', true)
                ->where('financedFees.value', '0.00')
                ->where('upfrontFees.value', '0.00')
                ->has('schedule', 60)
            );
    });

    it('calculates a novated lease and returns values greater than 0', function () {
        test()->travelTo('2024-07-30');

        Passport::actingAs($this->resolveActor('user'));

        $isGreaterThanZero = fn (string $value) => is_numeric($value) && (int) $value > 0;

        postJson(route('api.v2.calculators.structured-payments', [
            'name' => 'Novated Lease',
            'type' => ProductType::LeaseNovatedLease->value,
            'estimatedSettlementDate' => '2024-07-30',
            'purchaseAmount' => 150_000,
            'paymentTerms' => PaymentTerm::inArrears()->value,
            'loanReason' => '',
            'term' => 60,
            'paymentFrequency' => Frequency::monthly()->value,
            'lctApplies' => true,
            'fuelEfficient' => true,
            'isCarLoan' => true,
            'wholesaleRate' => 6.00,
            'balloon' => [
                'method' => FinancialMethod::Dollar->value,
                'amount' => '',
                'percentage' => '',
            ],
            'brokerage' => [
                'method' => FinancialMethod::Dollar->value,
                'amount' => '',
                'percentage' => '',
            ],
        ]))
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->where('effectiveRate', $isGreaterThanZero)
                ->where('effectiveInterestRate', $isGreaterThanZero)
                ->where('totalRepayments.value', $isGreaterThanZero)
                ->where('totalInterestPayable.value', $isGreaterThanZero)
                ->where('amountFinancedExBrokerage.value', $isGreaterThanZero)
                ->where('amountFinancedIncBrokerage.value', $isGreaterThanZero)
                ->where('totalAmountFinanced.value', $isGreaterThanZero)
                ->where('regularPayment.value', $isGreaterThanZero)
                ->where('totalAmountFinancedExBrokerage.value', $isGreaterThanZero)
                ->where('totalAmountFinancedIncBrokerage.value', $isGreaterThanZero)
                ->where('repaymentExGst.value', $isGreaterThanZero)
                ->where('repaymentGstAmount.value', $isGreaterThanZero)
                ->where('repaymentTotalIncGst.value', $isGreaterThanZero)
                ->where('totalBalancePayable.value', $isGreaterThanZero)
                ->where('claimableGst.value', $isGreaterThanZero)
                ->where('luxuryCarTax.value', $isGreaterThanZero)
                ->where('nonClaimableGst.value', $isGreaterThanZero)
                ->where('gstAmount.value', $isGreaterThanZero)
                ->where('shouldDisplayRemainingPrincipal', true)
                ->where('financedFees.value', '0.00')
                ->where('upfrontFees.value', '0.00')
                ->has('schedule', 60)
            );
    });

    it('shows a validation error when the balloon amount is greater than the financed amount with funding requirements set', function () {
        test()->travelTo('2024-07-30');

        Passport::actingAs($this->resolveActor('user'));

        postJson(route('api.v2.calculators.structured-payments', [
            'name' => 'My structured payments',
            'type' => ProductType::ChattelMortgageSSA->value,
            'estimatedSettlementDate' => '2024-07-30',
            'purchaseAmount' => 65_000,
            'cashDeposit' => 1_000,
            'tradeInAmount' => 20_000,
            'payoutAmount' => 1_000,
            'financedPolicies' => 1_000,
            'paymentTerms' => PaymentTerm::inArrears()->value,
            'loanReason' => '',
            'term' => 60,
            'paymentFrequency' => Frequency::monthly()->value,
            'wholesaleRate' => 8.54,
            'balloon' => [
                'method' => FinancialMethod::Dollar->value,
                'amount' => 60_000,
            ],
            'brokerage' => [
                'method' => FinancialMethod::Dollar->value,
                'amount' => '',
                'percentage' => '',
            ],
        ]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors('balloon.amount');
    });

    it('shows a validation error when the brokerage amount is greater than the financed amount with funding requirements set', function () {
        test()->travelTo('2024-07-30');

        Passport::actingAs($this->resolveActor('user'));

        postJson(route('api.v2.calculators.structured-payments', [
            'name' => 'My structured payments',
            'type' => ProductType::ChattelMortgageSSA->value,
            'estimatedSettlementDate' => '2024-07-30',
            'purchaseAmount' => 65_000,
            'cashDeposit' => 1_000,
            'tradeInAmount' => 20_000,
            'payoutAmount' => 1_000,
            'financedPolicies' => 1_000,
            'paymentTerms' => PaymentTerm::inArrears()->value,
            'loanReason' => '',
            'term' => 60,
            'paymentFrequency' => Frequency::monthly()->value,
            'wholesaleRate' => 8.54,
            'balloon' => [
                'method' => FinancialMethod::Dollar->value,
                'amount' => '',
                'percentage' => '',
            ],
            'brokerage' => [
                'method' => FinancialMethod::Dollar->value,
                'amount' => 60_000,
                'percentage' => '',
            ],
        ]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors('brokerage.amount');
    });
});
