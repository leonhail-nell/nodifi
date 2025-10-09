<?php

declare(strict_types=1);

use App\Enablement\Http\Controllers\GetLoanDetailsController;
use App\Enums\Applications\ProductType;
use App\Enums\YesNo;
use App\Models\Application\AmortisationSchedule;
use App\Models\Application\Application;
use App\Models\Application\ScheduledPayment;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Enum\Values\PaymentTerm;
use App\Nodifi\Enum\Values\PersonalLoanReason;
use App\Nodifi\Money\Money;
use App\User;
use Illuminate\Support\Facades\Date;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

describe(GetLoanDetailsController::class, function () {
    it('authorises the endpoint', function () {
        $application = Application::factory()->withLoan([
            'loan_type' => LoanType::unsecured(),
            'finance_for_business_purposes' => YesNo::No->value,
        ])->create([
            'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
        ]);

        getJson(route('api.v2.applications.enablement.loan-details', [
            'application' => $application->guid,
        ]))->assertUnauthorized();
    });

    it('prevents access if the user does not have permission to the provided application', function () {
        $application = Application::factory()->withLoan([
            'loan_type' => LoanType::unsecured(),
            'finance_for_business_purposes' => YesNo::No->value,
        ])->create([
            'owner_user_id' => User::factory()->active()->create()->id,
        ]);

        Passport::actingAs($this->resolveActor('user'));

        getJson(route('api.v2.applications.enablement.loan-details', [
            'application' => $application->guid,
        ]))->assertForbidden();
    });

    it('displays only the specific unsecured loan details for an application/loan', function () {
        $application = Application::factory()->withLoan([
            'loan_type' => LoanType::unsecured(),
            'other_lender_name' => 'Other Lender',
            'finance_for_business_purposes' => YesNo::No->value,
            'actual_balloon' => 1000,
            'actual_payment_terms' => PaymentTerm::inArrears()->value,
            'personal_loan_reason' => PersonalLoanReason::homeImprovements()->value,
        ])->create([
            'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
        ]);

        Passport::actingAs($actor);

        getJson(route('api.v2.applications.enablement.loan-details', [
            'application' => $application->guid,
        ]))->assertOk()
            ->tap(function (TestResponse $response) use ($application) {
                expect($response->json())
                    ->id->toBe($application->loan->id)
                    ->isUnsecured->toBeTrue()
                    ->lenderDetailsData->not->toBeEmpty()
                    ->lenderDetailsData->otherLenderName->toBe('Other Lender')
                    ->lenderDetailsData->balloon->amount->value->toBe('1000.00')
                    ->lenderDetailsData->paymentTerms->toBe(PaymentTerm::inArrears()->value)
                    ->lenderDetailsData->personalLoanReason->toBe(PersonalLoanReason::homeImprovements()->value)
                    ->fundingInsuranceData->not->toBeEmpty()
                    ->fundingRequirementsData->toBeNull();
            });
    });

    it('displays the loan details for an commercial application/loan', function () {
        $application = Application::factory()->withPurchases([
            'purchase_price' => 5000,
        ])->withLoan([
            'loan_type' => LoanType::assetFinance(),
            'finance_for_business_purposes' => YesNo::Yes->value,
            'actual_balloon' => 1000,
            'actual_payment_terms' => PaymentTerm::inArrears()->value,
            'actual_required_loan_amount' => 10000,
            'sale_type' => 'sale',
        ])->create([
            'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
        ]);

        Passport::actingAs($actor);

        getJson(route('api.v2.applications.enablement.loan-details', [
            'application' => $application->guid,
        ]))->assertOk()
            ->tap(function (TestResponse $response) use ($application) {
                expect($response->json())
                    ->id->toBe($application->loan->id)
                    ->isUnsecured->toBeFalse()
                    ->lenderDetailsData->not->toBeEmpty()
                    ->lenderDetailsData->balloon->amount->value->toBe('1000.00')
                    ->lenderDetailsData->paymentTerms->toBe(PaymentTerm::inArrears()->value)
                    ->fundingInsuranceData->not->toBeEmpty()
                    ->fundingRequirementsData->not->toBeEmpty()
                    ->fundingRequirementsData->purchasePrice->value->toBe('5000.00')
                    ->fundingRequirementsData->requiredLoanAmount->value->toBe('10000.00');
            });
    });

    it('displays the loan details for an consumer asset finance loan', function () {
        $application = Application::factory()->withPurchases([
            'purchase_price' => 5000,
        ])->withLoan([
            'loan_type' => LoanType::assetFinance(),
            'finance_for_business_purposes' => YesNo::No->value,
            'actual_balloon' => 1000,
            'actual_payment_terms' => PaymentTerm::inArrears()->value,
            'actual_required_loan_amount' => 10000,
            'sum_purchase_price' => 5000,
            'sale_type' => 'sale',
        ])->create([
            'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
        ]);

        Passport::actingAs($actor);

        getJson(route('api.v2.applications.enablement.loan-details', [
            'application' => $application->guid,
        ]))->assertOk()
            ->tap(function (TestResponse $response) use ($application) {
                expect($response->json())
                    ->id->toBe($application->loan->id)
                    ->isUnsecured->toBeFalse()
                    ->lenderDetailsData->not->toBeEmpty()
                    ->lenderDetailsData->balloon->amount->value->toBe('1000.00')
                    ->lenderDetailsData->paymentTerms->toBe(PaymentTerm::inArrears()->value)
                    ->fundingInsuranceData->not->toBeEmpty()
                    ->fundingRequirementsData->not->toBeEmpty()
                    ->fundingRequirementsData->purchasePrice->value->toBe('5000.00')
                    ->fundingRequirementsData->requiredLoanAmount->value->toBe('10000.00');
            });
    });

    it('will not show the personal loan reason for an unsecured commercial loan', function () {
        $application = Application::factory()->withLoan([
            'loan_type' => LoanType::unsecured(),
            'finance_for_business_purposes' => YesNo::Yes->value,
            'actual_balloon' => 1000,
            'actual_payment_terms' => PaymentTerm::inArrears()->value,
            'personal_loan_reason' => PersonalLoanReason::homeImprovements()->value,
        ])->create([
            'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
        ]);

        Passport::actingAs($actor);

        getJson(route('api.v2.applications.enablement.loan-details', [
            'application' => $application->guid,
        ]))
            ->assertOk()
            ->tap(function (TestResponse $response) use ($application) {
                expect($response->json())
                    ->id->toBe($application->loan->id)
                    ->isUnsecured->toBeTrue()
                    ->lenderDetailsData->not->toBeEmpty()
                    ->lenderDetailsData->balloon->amount->value->toBe('1000.00')
                    ->lenderDetailsData->personalLoanReason->toBeNull()
                    ->fundingInsuranceData->not->toBeEmpty()
                    ->fundingRequirementsData->toBeNull();
            });
    });

    it('will calculate the correct values for financed and upfront fees on insurance', function () {
        $application = Application::factory()->withLoan([
            'loan_type' => LoanType::unsecured(),
            'finance_for_business_purposes' => YesNo::No->value,
            'actual_bank_fees' => 1000,
            'bank_fees_financed' => true,
            'actual_risk_fee' => 500,
            'risk_fee_financed' => false,
            'actual_ppsr_fee' => 200,
            'pssr_fee_financed' => true,
            'actual_other_bank_fees' => 300,
            'other_bank_fees_financed' => false,
            'actual_broker_fee' => 50,
            'origination_fee_financed' => true,
            'actual_lender_rebate' => 100,
        ])->create([
            'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
        ]);

        Passport::actingAs($actor);

        getJson(route('api.v2.applications.enablement.loan-details', [
            'application' => $application->guid,
        ]))->assertOk()
            ->tap(function (TestResponse $response) use ($application) {
                expect($response->json())
                    ->id->toBe($application->loan->id)
                    ->isUnsecured->toBeTrue()
                    ->fundingInsuranceData->not->toBeEmpty()
                    ->fundingInsuranceData->originationFee->value->toBe('50.00')
                    ->fundingInsuranceData->lenderRebate->value->toBe('100.00')
                    ->fundingInsuranceData->totalBankFees->value->toBe('2000.00')
                    ->fundingInsuranceData->totalUpfrontFees->value->toBe('800.00')
                    ->fundingInsuranceData->totalFinancedFees->value->toBe('1250.00')
                    ->fundingRequirementsData->toBeNull();
            });
    });

    it('will return the application when it is in a closed state', function () {
        $lostApplication = Application::factory()->lost()->withLoan([
            'loan_type' => LoanType::unsecured(),
            'finance_for_business_purposes' => YesNo::No->value,
            'estimated_settlement' => '2024-09-09',
        ])->create([
            'settlement_date' => null,
            'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
        ]);

        $settledApplication = Application::factory()->settled()->withLoan([
            'loan_type' => LoanType::unsecured(),
            'finance_for_business_purposes' => YesNo::No->value,
            'estimated_settlement' => null,
        ])->create([
            'settlement_date' => '2024-09-10',
            'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
        ]);

        Passport::actingAs($actor);

        getJson(route('api.v2.applications.enablement.loan-details', [
            'application' => $lostApplication->guid,
        ]))->assertOk()
            ->tap(function (TestResponse $response) use ($lostApplication) {
                expect($response->json())
                    ->id->toBe($lostApplication->loan->id)
                    ->isApplicationClosed->toBeTrue()
                    ->isUnsecured->toBeTrue()
                    ->settlementDate->toBeNull()
                    ->estimatedSettlement->toBe('2024-09-09');
            });

        getJson(route('api.v2.applications.enablement.loan-details', [
            'application' => $settledApplication->guid,
        ]))->assertOk()
            ->tap(function (TestResponse $response) use ($settledApplication) {
                expect($response->json())
                    ->id->toBe($settledApplication->loan->id)
                    ->isApplicationClosed->toBeTrue()
                    ->isUnsecured->toBeTrue()
                    ->settlementDate->toBe('2024-09-10')
                    ->estimatedSettlement->toBeNull();
            });
    });
});

it('returns structured payments', function () {
    $application = Application::factory()->withLoan([
        'loan_type' => LoanType::assetFinance(),
        'finance_for_business_purposes' => YesNo::Yes->value,
    ])->create([
        'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
    ]);

    $application->loan->scheduledPayments()->save(ScheduledPayment::factory()->create([
        'period' => 5,
        'date' => Date::parse('2020-01-01'),
        'payment_amount' => new Money(10_000.12),
        'plus_regular_payment' => true,
    ]));

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.enablement.loan-details', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->tap(fn (TestResponse $response) => expect($response->json())
            ->scheduledPayments->toHaveCount(1)
            ->scheduledPayments->{0}->period->toBe(5)
            ->scheduledPayments->{0}->date->toBe('2020-01-01')
            ->scheduledPayments->{0}->paymentAmount->toBe('10000.12')
            ->scheduledPayments->{0}->plusRegularPayment->toBeTrue()
        );
});

it('returns an amortisation schedule', function () {
    $application = Application::factory()
        ->owned($actor = test()->resolveActor('user'))
        ->amortisation()
        ->create();

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.enablement.loan-details', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->isAmortisationSuccessful->toBeTrue()
            ->amortisationOutput->not->toBeNull()
        );
});

it('still returns an amortisation schedule with 0% interest rate', function () {
    $application = Application::factory()
        ->owned($actor = test()->resolveActor('user'))
        ->amortisation()
        ->create();

    $application->loan->update([
        'product_type' => ProductType::InsurancePremiumFunding,
        'actual_base_rate' => 0.0,
        'actual_required_loan_amount' => 799_999_999.99,
    ]);

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.enablement.loan-details', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->isAmortisationSuccessful->toBeTrue()
            ->amortisationOutput->not->toBeNull()
        );
});

it('does not fail if the amortisation schedule is not supported by the product type', function () {
    $application = Application::factory()
        ->owned($actor = test()->resolveActor('user'))
        ->amortisation()
        ->create();

    Passport::actingAs($actor);

    $application->loan->update([
        'product_type' => ProductType::BusinessFunding,
    ]);

    getJson(route('api.v2.applications.enablement.loan-details', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->isAmortisationSuccessful->toBeTrue()
            ->amortisationOutput->toBeNull()
        );
});

it('returns the amortisation schedule saved in the database if it exists', function () {
    $application = Application::factory()
        ->owned($actor = test()->resolveActor('user'))
        ->amortisation()
        ->create();

    Passport::actingAs($actor);

    $application->loan->amortisationSchedule()->save(AmortisationSchedule::factory()->create([
        'principal' => 123.45,
    ]));

    getJson(route('api.v2.applications.enablement.loan-details', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->isAmortisationSuccessful->toBeTrue()
            ->amortisationOutput->schedule->toHaveCount(1)
            ->amortisationOutput->schedule->{0}->principal->value->toBe('123.45')
        );
});

it('does not return a settlement date for applications that have not been settled', function () {
    Date::setTestNow('2026-01-01');

    $application = Application::factory()
        ->withLoan()
        ->owned()
        ->draft()
        ->create([
            'settlement_date' => Date::now(),
        ]);

    actingAs($application->owner);

    getJson(route('api.v2.applications.enablement.loan-details', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->settlementDate->toBeNull()
        );
});

it('returns a settlement date for applications that have been settled', function () {
    Date::setTestNow('2026-01-01');

    $application = Application::factory()
        ->withLoan()
        ->owned()
        ->settled()
        ->create([
            'settlement_date' => Date::now(),
        ]);

    actingAs($application->owner);

    getJson(route('api.v2.applications.enablement.loan-details', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->settlementDate->toBe('2026-01-01')
        );
});

it('does not return a settlement date for applications that have been lost', function () {
    Date::setTestNow('2026-01-01');

    $application = Application::factory()
        ->withLoan()
        ->owned()
        ->lost()
        ->create([
            'settlement_date' => Date::now(),
        ]);

    actingAs($application->owner);

    getJson(route('api.v2.applications.enablement.loan-details', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->settlementDate->toBeNull()
        );
});
