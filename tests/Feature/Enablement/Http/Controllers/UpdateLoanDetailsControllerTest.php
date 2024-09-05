<?php

declare(strict_types=1);

use App\Enablement\Http\Controllers\UpdateLoanDetailsController;
use App\Enums\LoanTerm;

use App\Enums\YesNo;
use App\Models\Application\Application;

use App\Models\Application\Loan;
use App\Nodifi\Enum\Values\Frequency;

use App\Nodifi\Enum\Values\LoanType;

use App\Nodifi\Enum\Values\PaymentTerm;

use App\Nodifi\Enum\Values\SaleType;
use Illuminate\Testing\TestResponse;
use Tests\TenantedTestCase;

use function Pest\Laravel\patchJson;

uses(TenantedTestCase::class)
    ->group('Enablement');

beforeEach(function () {
    $this->data = [
        'lender' => '1',
        'loanReference' => 'A-01234567',
        'loanTerm' => LoanTerm::TERM_48_MONTHS->value,
        'balloon' => 1000,
        'loanRate' => 2.50,
        'baseRate' => 1.75,
        'brokerage' => 2000,
        'paymentFrequency' => Frequency::monthly()->value,
        'paymentTerms' => PaymentTerm::inArrears()->value,
        'monthlyRepayment' => 1768.50,
        'monthlyAccountFees' => 3000,
        'saleType' => SaleType::dealer()->value,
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
        'payoutQuote' => 1456,
        'payoutQuoteExpiry' => '2024-02-01',
        'actualPayoutAmount' => 800.50,
        'lenderNotes' => 'This is a lender notes',
    ];
});

describe(UpdateLoanDetailsController::class, function () {
    it('authenticates the endpoint', function () {
        patchJson(route(
            name: 'api.v2.applications.enablement.loan-details',
            parameters: ['application' => Application::factory()->create()->guid]
        ))->assertUnauthorized();
    });

    it('will update the loan resource successfully', function () {
        $application = Application::factory()->withLoan([
            'finance_for_business_purposes' => YesNo::Yes->value,
            'loan_type' => LoanType::assetFinance()->value,
        ])->create([
            'owner_user_id' => $this->resolveActor('user')->id,
        ]);

        patchJson(
            uri: route(
                name: 'api.v2.applications.enablement.loan-details',
                parameters: ['application' => $application->guid]
            ),
            data: $this->data,
            headers: $this->authenticateAs($this->resolveActor('user')),
        )->assertOk()
            ->tap(fn (TestResponse $response) => expect($body = $response->json())
                ->id->toBe($application->loan->id)
                ->isUnsecured->toBeFalse()
                ->lenderDetailsData->loanReference->toBe('A-01234567')
                ->lenderDetailsData->loanTerm->toBe(LoanTerm::TERM_48_MONTHS->value)
                ->lenderDetailsData->balloon->value->toBe('1000.00')
                ->lenderDetailsData->loanRate->toBe(2.5)
                ->lenderDetailsData->brokerageIncGst->value->toBe('2000.00')
                ->lenderDetailsData->paymentFrequency->toBe(Frequency::monthly()->value)
                ->lenderDetailsData->paymentTerms->toBe(PaymentTerm::inArrears()->value)
                ->lenderDetailsData->monthlyRepayment->value->toBe('1768.50')
                ->lenderDetailsData->monthlyAccountKeepingFee->value->toBe('3000.00')
                ->fundingRequirementsData->saleType->toBe(SaleType::dealer()->value)
                ->fundingInsuranceData->originationFee->value->toBe('2000.00')
                ->fundingInsuranceData->originationFeeFinanced->toBeTrue()
                ->fundingInsuranceData->lenderRebate->value->toBe('500.00')
                ->fundingInsuranceData->establishmentFeeFinanced->toBeTrue()
                ->fundingInsuranceData->riskFee->value->toBe('1800.00')
                ->fundingInsuranceData->riskFeeFinanced->toBeFalse()
                ->fundingInsuranceData->ppsrFee->value->toBe('1100.00')
                ->fundingInsuranceData->ppsrFeeFinanced->toBeTrue()
                ->fundingInsuranceData->otherBankFees->value->toBe('2500.00')
                ->fundingInsuranceData->otherBankFeesFinanced->toBeFalse()
            );
    });

    it('will not allow the user to update loans if application is already closed', function () {
        $application = Application::factory()->withLoan()->lost()->create([
            'owner_user_id' => $this->resolveActor('user')->id,
        ]);

        patchJson(
            uri: route(
                name: 'api.v2.applications.enablement.loan-details',
                parameters: ['application' => $application->guid]
            ),
            data: $this->data,
            headers: $this->authenticateAs($this->resolveActor('user')),
        )->assertForbidden();
    });

    it('will update loans record if application is commercial', function () {
        $application = Application::factory()->create([
            'owner_user_id' => $this->resolveActor('user')->id,
        ]);

        $loan = $application->loan()->save(
            Loan::factory()->commercial()->create([
                'actual_balloon' => 2.30,
                'actual_payment_terms' => null,
                'sale_type' => null,
            ])
        );

        patchJson(
            uri: route(
                name: 'api.v2.applications.enablement.loan-details',
                parameters: ['application' => $application->guid]
            ),
            data: array_merge($this->data, [
                'balloon' => 900,
                'paymentTerms' => PaymentTerm::inArrears()->value,
                'saleType' => SaleType::dealer()->value,
            ]),
            headers: $this->authenticateAs($this->resolveActor('user')),
        )->assertOk()
            ->tap(fn (TestResponse $response) => expect($body = $response->json())
                ->id->toBe($application->loan->id)
                ->lenderDetailsData->balloon->value->toBe('900.00')
                ->lenderDetailsData->paymentTerms->toBe(PaymentTerm::inArrears()->value)
                ->fundingRequirementsData->saleType->toBe(SaleType::dealer()->value)
            );

        expect($loan->fresh())
            ->actual_balloon->toBe(900.0)
            ->actual_payment_terms->toBe(PaymentTerm::inArrears()->value)
            ->sale_type->toBe(SaleType::dealer()->value);
    });

    it('will not update loans record if application is personal loan', function () {
        $application = Application::factory()->create([
            'owner_user_id' => $this->resolveActor('user')->id,
        ]);

        $loan = $application->loan()->save(
            Loan::factory()->unsecured()->consumer()->create([
                'actual_balloon' => null,
                'actual_payment_terms' => null,
                'sale_type' => null,
            ])
        );

        unset($this->data['balloon'], $this->data['paymentTerms'], $this->data['saleType']);

        patchJson(
            uri: route(
                name: 'api.v2.applications.enablement.loan-details',
                parameters: ['application' => $application->guid]
            ),
            data: $this->data,
            headers: $this->authenticateAs($this->resolveActor('user')),
        )->assertOk()
            ->tap(fn (TestResponse $response) => expect($body = $response->json())
                ->id->toBe($application->loan->id)
                ->lenderDetailsData->balloon->value->toBeNull()
                ->lenderDetailsData->paymentTerms->toBeNull()
                ->fundingRequirementsData->saleTypes->toBeNull()
            );

        expect($loan->fresh())
            ->actual_balloon->toBeNull()
            ->actual_payment_terms->toBeNull()
            ->sale_type->toBeNull();
    });

    it('will not overwrite existing loan values', function () {
        $application = Application::factory()->create([
            'owner_user_id' => $this->resolveActor('user')->id,
        ]);

        $loan = $application->loan()->save(
            Loan::factory()->unsecured()->consumer()->create([
                'actual_balloon' => 1.50,
                'actual_payment_terms' => PaymentTerm::inAdvance()->value,
                'sale_type' => SaleType::privateSale()->value,
            ])
        );

        patchJson(
            uri: route(
                name: 'api.v2.applications.enablement.loan-details',
                parameters: ['application' => $application->guid]
            ),
            data: array_merge($this->data, [
                'paymentTerms' => PaymentTerm::inArrears()->value,
                'saleType' => SaleType::dealer()->value,
            ]),
            headers: $this->authenticateAs($this->resolveActor('user')),
        )->assertOk()
            ->tap(fn (TestResponse $response) => expect($body = $response->json())
                ->id->toBe($application->loan->id)
                ->lenderDetailsData->balloon->toBeNull()
                ->lenderDetailsData->paymentTerms->toBeNull()
                ->fundingRequirementsData->saleType->toBeNull()
            );

        expect($loan->fresh())
            ->actual_balloon->toBe(1.50)
            ->actual_payment_terms->toBe(PaymentTerm::inAdvance()->value)
            ->sale_type->toBe(SaleType::privateSale()->value);
    });

    it('validates boolean fields from the request', function () {
        $application = Application::factory()->withLoan([
            'finance_for_business_purposes' => YesNo::No->value,
            'loan_type' => LoanType::unsecured()->value,
        ])->create([
            'owner_user_id' => $this->resolveActor('user')->id,
        ]);

        patchJson(
            uri: route(
                name: 'api.v2.applications.enablement.loan-details',
                parameters: ['application' => $application->guid]
            ),
            data: array_merge($this->data, [
                'originationFeeFinanced' => null,
                'establishmentFeeFinanced' => null,
                'riskFeeFinanced' => null,
                'ppsrFeeFinanced' => null,
                'otherBankFeesFinanced' => null,
            ]),
            headers: $this->authenticateAs($this->resolveActor('user')),
        )->assertBadRequest()
            ->assertValidationFields(
                'establishmentFeeFinanced',
                'originationFeeFinanced',
                'otherBankFeesFinanced',
                'ppsrFeeFinanced',
                'riskFeeFinanced',
            );
    });

    it('validates numeric fields from the request', function () {
        $application = Application::factory()->withLoan()->create([
            'owner_user_id' => $this->resolveActor('user')->id,
        ]);

        patchJson(
            uri: route(
                name: 'api.v2.applications.enablement.loan-details',
                parameters: ['application' => $application->guid]
            ),
            data: array_merge($this->data, [
                'balloon' => -123.50,
                'loanRate' => 'this is loan rate',
                'brokerage' => -123.50,
                'monthlyRepayment' => false,
                'monthlyAccountFees' => false,
                'originationFee' => false,
                'lenderRebate' => 'sample string',
                'establishmentFee' => -123.50,
                'riskFee' => -123.50,
                'ppsrFee' => -123.50,
                'otherBankFees' => -123.50,
                'payoutQuote' => -123.50,
                'actualPayoutAmount' => -123.50,
            ]),
            headers: $this->authenticateAs($this->resolveActor('user')),
        )->assertBadRequest()
            ->assertValidationFields(
                'actualPayoutAmount',
                'balloon',
                'brokerage',
                'establishmentFee',
                'lenderRebate',
                'loanRate',
                'monthlyAccountFees',
                'monthlyRepayment',
                'originationFee',
                'otherBankFees',
                'payoutQuote',
                'ppsrFee',
                'riskFee',
            );
    });

    it('validates required fields if application is commercial', function () {
        $application = Application::factory()->withLoan([
            'finance_for_business_purposes' => YesNo::Yes->value,
            'loan_type' => LoanType::assetFinance()->value,
        ])->create([
            'owner_user_id' => $this->resolveActor('user')->id,
        ]);

        patchJson(
            uri: route(
                name: 'api.v2.applications.enablement.loan-details',
                parameters: ['application' => $application->guid]
            ),
            data: [],
            headers: $this->authenticateAs($this->resolveActor('user')),
        )->assertBadRequest()
            ->assertValidationFields(
                'actualPayoutAmount',
                'balloon',
                'baseRate',
                'brokerage',
                'establishmentFee',
                'establishmentFeeFinanced',
                'lender',
                'lenderNotes',
                'lenderRebate',
                'loanRate',
                'loanReference',
                'loanTerm',
                'monthlyAccountFees',
                'monthlyRepayment',
                'originationFee',
                'otherBankFees',
                'otherBankFeesFinanced',
                'paymentFrequency',
                'paymentTerms',
                'payoutQuote',
                'payoutQuoteExpiry',
                'ppsrFee',
                'ppsrFeeFinanced',
                'riskFee',
                'riskFeeFinanced',
                'saleType',
            );
    });

    it('validates required fields if application is unsecured', function () {
        $application = Application::factory()->withLoan([
            'finance_for_business_purposes' => YesNo::No->value,
            'loan_type' => LoanType::unsecured()->value,
        ])->create([
            'owner_user_id' => $this->resolveActor('user')->id,
        ]);

        patchJson(
            uri: route(
                name: 'api.v2.applications.enablement.loan-details',
                parameters: ['application' => $application->guid]
            ),
            data: [],
            headers: $this->authenticateAs($this->resolveActor('user')),
        )->assertBadRequest()
            ->assertValidationFields(
                'actualPayoutAmount',
                'baseRate',
                'brokerage',
                'establishmentFee',
                'establishmentFeeFinanced',
                'lender',
                'lenderNotes',
                'lenderRebate',
                'loanRate',
                'loanReference',
                'loanTerm',
                'monthlyAccountFees',
                'monthlyRepayment',
                'originationFee',
                'otherBankFees',
                'otherBankFeesFinanced',
                'paymentFrequency',
                'payoutQuote',
                'payoutQuoteExpiry',
                'ppsrFee',
                'ppsrFeeFinanced',
                'riskFee',
                'riskFeeFinanced',
            );
    });
});
