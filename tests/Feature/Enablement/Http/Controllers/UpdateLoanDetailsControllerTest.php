<?php

declare(strict_types=1);

use App\Enablement\Enums\BrokerageMethod;
use App\Enablement\Http\Controllers\UpdateLoanDetailsController;
use App\Enums\Applications\ProductType;
use App\Enums\FinancialMethod;
use App\Enums\LoanTerm;
use App\Enums\YesNo;
use App\Models\Application\Application;
use App\Models\Application\Loan;
use App\Models\Application\Purchase;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Enum\Values\PaymentTerm;
use App\Nodifi\Enum\Values\PersonalLoanReason;
use App\Nodifi\Enum\Values\SaleType;
use Illuminate\Support\Facades\Date;
use Illuminate\Testing\TestResponse;
use Tests\TenantedTestCase;

use function Pest\Laravel\patchJson;

uses(TenantedTestCase::class)
    ->group('Enablement');

beforeEach(function () {
    Date::setTestNow('2026-03-04');

    $this->data = [
        'productType' => ProductType::ChattelMortgageSSA->value,
        'lender' => '1',
        'loanReference' => 'A-01234567',
        'paymentTerm' => LoanTerm::TERM_48_MONTHS->value,
        'requiredLoanAmount' => 1_000_000,
        'balloon' => [
            'amount' => 1_000,
            'percentage' => 12.34,
            'method' => FinancialMethod::Dollar->value,
        ],
        'loanRate' => 2.50,
        'baseRate' => 1.75,
        'brokerage' => [
            'amountIncGst' => 2000,
            'percentageIncGst' => 0,
            'amountExGst' => 0,
            'method' => BrokerageMethod::IncGstDollar->value,
        ],
        'paymentFrequency' => Frequency::monthly()->value,
        'paymentTerms' => PaymentTerm::inArrears()->value,
        'monthlyAccountFees' => 3000,
        'lenderNotes' => 'This is a lender notes',
        'estimatedSettlement' => '2027-01-01',
        'settlementDate' => '2026-03-04',
        'isGstExempt' => false,
        'gstFreeAmount' => '0',
        'isCarLoan' => false,
        'lctApplies' => false,
        'isFuelEfficient' => false,
        'isEffectiveRateAdjusted' => false,
        'isRegularRepaymentAdjusted' => false,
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

describe(UpdateLoanDetailsController::class, function () {
    it('authenticates the endpoint', function () {
        patchJson(route(
            name: 'api.v2.applications.enablement.loan-details.update',
            parameters: ['application' => Application::factory()->create()->guid]
        ))->assertUnauthorized();
    });

    it('will update the loan resource successfully', function () {
        $application = Application::factory()->commercialEntity()->withLoan([
            'finance_for_business_purposes' => YesNo::Yes->value,
        ])->create([
            'owner_user_id' => $this->resolveActor('user')->id,
        ]);

        patchJson(
            uri: route(
                name: 'api.v2.applications.enablement.loan-details.update',
                parameters: ['application' => $application->guid]
            ),
            data: $this->data,
            headers: $this->authenticateAs($this->resolveActor('user')),
        )
            ->assertOk()
            ->tap(
                fn (TestResponse $response) => expect($response->json())
                    ->id->toBe($application->loan->id)
                    ->productType->toBe(ProductType::ChattelMortgageSSA->value)
                    ->isUnsecured->toBeFalse()
                    ->settlementDate->toBeNull()
                    ->estimatedSettlement->toBe('2027-01-01')
                    ->lenderDetailsData->loanReference->toBe('A-01234567')
                    ->lenderDetailsData->paymentTerm->toBe(LoanTerm::TERM_48_MONTHS->value)
                    ->lenderDetailsData->balloon->amount->value->toBe('1000.00')
                    ->lenderDetailsData->loanRate->toBe(2.50)
                    ->lenderDetailsData->baseRate->toBe(1.75)
                    ->lenderDetailsData->brokerageIncGst->amount->value->toBe('2000.00')
                    ->lenderDetailsData->paymentFrequency->toBe(Frequency::monthly()->value)
                    ->lenderDetailsData->paymentTerms->toBe(PaymentTerm::inArrears()->value)
                    ->lenderDetailsData->monthlyRepayment->value->toBe('3000.00')
                    ->lenderDetailsData->monthlyAccountKeepingFee->value->toBe('3000.00')
                    ->lenderDetailsData->personalLoanReason->toBe(null)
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

    it('will update loans record if application is commercial', function () {
        $application = Application::factory()->commercialEntity()->create([
            'owner_user_id' => $this->resolveActor('user')->id,
        ]);

        $loan = tap($application->loan)->update([
            'actual_balloon' => 2.30,
            'actual_payment_terms' => null,
            'sale_type' => null,
        ]);

        patchJson(
            uri: route(
                name: 'api.v2.applications.enablement.loan-details.update',
                parameters: ['application' => $application->guid]
            ),
            data: array_merge($this->data, [
                'balloon' => [
                    'amount' => 900,
                    'percentage' => 12.34,
                    'method' => FinancialMethod::Dollar,
                ],
                'paymentTerms' => PaymentTerm::inArrears()->value,
                'saleType' => SaleType::dealer()->value,
            ]),
            headers: $this->authenticateAs($this->resolveActor('user')),
        )->assertOk()
            ->tap(
                fn (TestResponse $response) => expect($body = $response->json())
                    ->id->toBe($application->loan->id)
                    ->lenderDetailsData->balloon->amount->value->toBe('900.00')
                    ->lenderDetailsData->paymentTerms->toBe(PaymentTerm::inArrears()->value)
                    ->fundingRequirementsData->saleType->toBe(SaleType::dealer()->value)
            );

        expect($loan->fresh())
            ->actual_balloon->toBe(900.0)
            ->actual_payment_terms->toBe(PaymentTerm::inArrears()->value)
            ->sale_type->toBe(SaleType::dealer()->value);
    });

    it('will update loans record only with suitable personal loan information', function () {
        $application = Application::factory()->consumerIndividual()->create([
            'owner_user_id' => $this->resolveActor('user')->id,
        ]);

        $loan = tap($application->loan)->update([
            'loan_type' => LoanType::unsecured()->value,
            'actual_balloon' => null,
            'actual_payment_terms' => null,
            'sale_type' => null,
        ]);

        patchJson(
            uri: route(
                name: 'api.v2.applications.enablement.loan-details.update',
                parameters: ['application' => $application->guid]
            ),
            data: [
                ...$this->data,
                'productType' => ProductType::PersonalLoan->value,
            ],
            headers: $this->authenticateAs($this->resolveActor('user')),
        )->assertOk()
            ->tap(
                fn (TestResponse $response) => expect($body = $response->json())
                    ->id->toBe($application->loan->id)
                    ->lenderDetailsData->balloon->amount->value->toBe('0.00')
                    ->lenderDetailsData->personalLoanReason->toBe(PersonalLoanReason::education()->value)
                    ->fundingRequirementsData->saleTypes->toBeNull()
            );

        expect($loan->fresh())
            ->actual_balloon->toBeNull()
            ->sale_type->toBeNull()
            ->personal_loan_reason->toBe(PersonalLoanReason::education()->value);
    });

    it('will prevent the user from updating fields if not applicable to an unsecured loan', function () {
        $application = Application::factory()->commercialEntity()->create([
            'owner_user_id' => $this->resolveActor('user')->id,
        ]);

        $loan = $application->loan()->save(
            Loan::factory()->unsecured()->consumer()->create([
                'actual_balloon' => null,
                'actual_payment_terms' => null,
                'sale_type' => null,
            ])
        );

        patchJson(
            uri: route(
                name: 'api.v2.applications.enablement.loan-details.update',
                parameters: ['application' => $application->guid]
            ),
            data: array_merge($this->data, [
                'productType' => ProductType::BusinessFunding,
                'balloon' => [
                    'amount' => '23000',
                    'method' => FinancialMethod::Dollar->value,
                ],
                'paymentTerms' => PaymentTerm::inArrears()->value,
                'saleType' => SaleType::dealer()->value,
            ]),
            headers: $this->authenticateAs($this->resolveActor('user')),
        )
            ->assertOk()
            ->tap(
                fn (TestResponse $response) => expect($response->json())
                    ->id->toBe($application->loan->id)
                    ->lenderDetailsData->balloon->amount->value->toBe('0.00')
                    ->lenderDetailsData->paymentTerms->toBe(PaymentTerm::inArrears()->value)
                    ->fundingRequirementsData->saleType->toBeNull()
            );

        expect($loan->fresh())
            ->actual_balloon->toBeNull()
            // While the stored value is `null`, this is calculated and returns a default value
            ->actual_payment_terms->toBe(PaymentTerm::inArrears()->value)
            ->sale_type->toBeNull();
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
                name: 'api.v2.applications.enablement.loan-details.update',
                parameters: ['application' => $application->guid]
            ),
            data: array_merge($this->data, [
                'feeRequirements' => [
                    'originationFeeFinanced' => null,
                    'establishmentFeeFinanced' => null,
                    'riskFeeFinanced' => null,
                    'ppsrFeeFinanced' => null,
                    'otherBankFeesFinanced' => null,
                ],
            ]),
            headers: $this->authenticateAs($this->resolveActor('user')),
        )->assertUnprocessable()
            ->assertValidationFields(
                'productType',
                'feeRequirements.establishmentFeeFinanced',
                'feeRequirements.originationFeeFinanced',
                'feeRequirements.otherBankFeesFinanced',
                'feeRequirements.ppsrFeeFinanced',
                'feeRequirements.riskFeeFinanced',
            );
    });

    it('validates numeric fields from the request', function () {
        $application = Application::factory()->commercialEntity()->create([
            'owner_user_id' => $this->resolveActor('user')->id,
        ]);

        patchJson(
            uri: route(
                name: 'api.v2.applications.enablement.loan-details.update',
                parameters: ['application' => $application->guid]
            ),
            data: array_merge($this->data, [
                'loanRate' => 'this is loan rate',
                'brokerage' => [
                    'amountIncGst' => -123.50,
                    'amountExGst' => -123.50,
                    'percentageExGst' => -123.50,
                    'method' => BrokerageMethod::IncGstDollar,
                ],
                'monthlyAccountFees' => false,
                'feeRequirements' => [
                    'originationFee' => false,
                    'lenderRebate' => 'sample string',
                    'establishmentFee' => -123.50,
                    'riskFee' => -123.50,
                    'ppsrFee' => -123.50,
                    'otherBankFees' => -123.50,
                    'originationFeeFinanced' => true,
                    'establishmentFeeFinanced' => true,
                    'riskFeeFinanced' => true,
                    'ppsrFeeFinanced' => true,
                    'otherBankFeesFinanced' => true,
                ],
            ]),
            headers: $this->authenticateAs($this->resolveActor('user')),
        )->assertUnprocessable()
            ->assertValidationFields(
                'brokerage.amountIncGst',
                'brokerage.amountExGst',
                'brokerage.percentageExGst',
                'loanRate',
                'monthlyAccountFees',
                'feeRequirements.establishmentFee',
                'feeRequirements.lenderRebate',
                'feeRequirements.originationFee',
                'feeRequirements.otherBankFees',
                'feeRequirements.ppsrFee',
                'feeRequirements.riskFee',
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
                name: 'api.v2.applications.enablement.loan-details.update',
                parameters: ['application' => $application->guid]
            ),
            data: [],
            headers: $this->authenticateAs($this->resolveActor('user')),
        )->assertUnprocessable()
            ->assertValidationFields(
                'brokerage',
                'brokerage.method',
                'paymentTerm',
                'paymentFrequency',
                'productType',
                'isGstExempt',
                'isCarLoan',
                'lctApplies',
                'isFuelEfficient',
                'isEffectiveRateAdjusted',
                'isRegularRepaymentAdjusted',
                'feeRequirements.establishmentFeeFinanced',
                'feeRequirements.originationFeeFinanced',
                'feeRequirements.otherBankFeesFinanced',
                'feeRequirements.ppsrFeeFinanced',
                'feeRequirements.riskFeeFinanced',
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
                name: 'api.v2.applications.enablement.loan-details.update',
                parameters: ['application' => $application->guid]
            ),
            data: [],
            headers: $this->authenticateAs($this->resolveActor('user')),
        )->assertUnprocessable()
            ->assertValidationFields(
                'brokerage',
                'brokerage.method',
                'paymentTerm',
                'paymentFrequency',
                'productType',
                'isGstExempt',
                'isCarLoan',
                'lctApplies',
                'isFuelEfficient',
                'isEffectiveRateAdjusted',
                'isRegularRepaymentAdjusted',
                'feeRequirements.establishmentFeeFinanced',
                'feeRequirements.originationFeeFinanced',
                'feeRequirements.otherBankFeesFinanced',
                'feeRequirements.ppsrFeeFinanced',
                'feeRequirements.riskFeeFinanced',
            );
    });

    it('will allows the user to update the actual loan amount of an unsecured loan', function () {
        $application = Application::factory()->consumerIndividual()->create([
            'owner_user_id' => $this->resolveActor('user')->id,
        ]);
        $application->loan->update([
            'finance_for_business_purposes' => YesNo::No->value,
            'actual_required_loan_amount' => 2000,
        ]);

        patchJson(
            uri: route(
                name: 'api.v2.applications.enablement.loan-details.update',
                parameters: ['application' => $application->guid]
            ),
            data: array_merge($this->data, [
                'productType' => ProductType::PersonalLoan->value,
                'requiredLoanAmount' => '3000',
            ]),
            headers: $this->authenticateAs($this->resolveActor('user')),
        )->assertOk()
            ->tap(
                fn (TestResponse $response) => expect($response->json())
                    ->id->toBe($application->loan->id)
                    ->lenderDetailsData->requiredAmount->value->toBe('3000.00')
            );

        expect($application->loan->fresh())
            ->actual_required_loan_amount->toBe(3000.0);
    });

    it('will prevent the user from updating the actual loan amount if a secured loan', function () {
        $application = Application::factory()->consumerIndividual()->create([
            'owner_user_id' => $this->resolveActor('user')->id,
        ]);

        $application->loan->update([
            'product_type' => ProductType::ConsumerLoan,
            'finance_for_business_purposes' => YesNo::No->value,
            'loan_type' => LoanType::assetFinance()->value,
        ]);

        $application->purchases()->delete();

        $application->purchases()->save(Purchase::factory()->create([
            'purchase_price' => 2000,
            'cash_deposit' => 0,
            'trade_in_amount' => 0,
            'payout_amount' => 0,
        ]));

        patchJson(
            uri: route(
                name: 'api.v2.applications.enablement.loan-details.update',
                parameters: ['application' => $application->guid]
            ),
            data: array_merge($this->data, [
                'productType' => ProductType::ConsumerLoan->value,
                'requiredLoanAmount' => '3000',
            ]),
            headers: $this->authenticateAs($this->resolveActor('user')),
        )->assertOk()
            ->tap(
                fn (TestResponse $response) => expect($response->json())
                    ->id->toBe($application->loan->id)
                    ->lenderDetailsData->requiredAmount->value->toBe('2000.00')
            );

        expect($application->loan->fresh())
            ->actual_required_loan_amount->toBe(2000.0);
    });

    it('rejects future settlement date', function () {
        $application = Application::factory()->commercialEntity()->withLoan([
            'finance_for_business_purposes' => YesNo::Yes->value,
        ])->create([
            'status' => ApplicationStatus::closedWon(),
            'stage' => ApplicationStage::closedWon(),
            'owner_user_id' => $this->resolveActor('user')->id,
        ]);

        patchJson(
            uri: route(
                name: 'api.v2.applications.enablement.loan-details.update',
                parameters: ['application' => $application->guid]
            ),
            data: array_merge($this->data, [
                'settlementDate' => '2027-02-02',
            ]),
            headers: $this->authenticateAs($this->resolveActor('user')),
        )
            ->assertJsonFragment([
                'settlementDate' => ['The settlement date field must be a date before or equal to tomorrow.'],
            ])
            ->assertUnprocessable()
            ->assertValidationFields(
                'settlementDate'
            );

        expect($application->fresh())
            ->settlement_date->toBeNull();
    });
});

it('allows today as a settlement date', function () {
    $originalTz = config('app.timezone');

    date_default_timezone_set('Australia/Adelaide');
    config(['app.timezone' => 'Australia/Adelaide']);
    Date::setTestNow('2026-03-04 14:31:00');

    $application = Application::factory()->commercialEntity()->withLoan([
        'finance_for_business_purposes' => YesNo::Yes->value,
    ])->create([
        'owner_user_id' => $this->resolveActor('user')->id,
    ]);

    $application->update([
        'status' => ApplicationStatus::closedWon(),
        'stage' => ApplicationStage::closedWon(),
    ]);

    patchJson(
        uri: route(
            name: 'api.v2.applications.enablement.loan-details.update',
            parameters: ['application' => $application->guid]
        ),
        data: array_merge($this->data, [
            'settlementDate' => '2026-03-04T00:00:00.000Z',
        ]),
        headers: $this->authenticateAs($this->resolveActor('user')),
    )
        ->assertOk();

    expect($application->settlement_date->format('Y-m-d'))->toBe('2026-03-04');

    date_default_timezone_set($originalTz);
    config(['app.timezone' => $originalTz]);
});
