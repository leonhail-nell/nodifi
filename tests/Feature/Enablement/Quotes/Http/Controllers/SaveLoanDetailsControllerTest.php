<?php

declare(strict_types=1);

use App\Enums\LenderSlug;
use App\Enums\YesNo;
use App\Models\Application\Application;
use App\Models\Application\ApplicationQuote;
use App\Models\Application\Lender;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\PaymentTerm;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

it('saves loan details from lender comparison', function () {
    $application = Application::factory()
        ->commercialTrustCompanyTrustee()
        ->owned($actor = $this->resolveActor('user'))
        ->has(ApplicationQuote::factory()->lenderComparison())
        ->create([
            'owner_user_id' => $actor->id,
        ]);

    Passport::actingAs($actor);

    postJson(
        uri: route('api.v2.applications.enablement.quotes.loan-details.store', [
            'application' => $application->guid,
            'applicationQuote' => $application->applicationQuotes->first()->id,
        ]),
        data: [
            'lender' => LenderSlug::Plenti,
        ]
    )
        ->assertNoContent();

    $lender = Lender::where('slug', LenderSlug::Plenti)->firstOrFail();

    expect($application->refresh()->loan)
        ->actual_lender_id->toBe($lender->id);
});

it('fails if the application requires BID', function () {
    $application = Application::factory()
        ->withLoan()
        ->owned($actor = $this->resolveActor('user'))
        ->has(ApplicationQuote::factory()->lenderComparison())
        ->create();

    $actor->userSetting->update([
        'bid' => 1,
    ]);

    Passport::actingAs($actor);

    postJson(
        uri: route('api.v2.applications.enablement.quotes.loan-details.store', [
            'application' => $application->guid,
            'applicationQuote' => $application->applicationQuotes->first()->id,
        ]),
        data: [
            'lender' => LenderSlug::Plenti,
        ]
    )
        ->assertUnprocessable()
        ->assertValidationFields('application');
});

it('fails if the application requires cpdd', function () {
    $application = Application::factory()
        ->withLoan()
        ->owned($actor = $this->resolveActor('user'))
        ->has(ApplicationQuote::factory()->lenderComparison())
        ->create();

    $actor->userSetting->update([
        'b2b' => 1,
    ]);

    Passport::actingAs($actor);

    postJson(
        uri: route('api.v2.applications.enablement.quotes.loan-details.store', [
            'application' => $application->guid,
            'applicationQuote' => $application->applicationQuotes->first()->id,
        ]),
        data: [
            'lender' => LenderSlug::Plenti,
        ]
    )
        ->assertUnprocessable()
        ->assertValidationFields('application');
});

it('fails if the application is closed', function () {
    $application = Application::factory()
        ->withLoan()
        ->owned($actor = $this->resolveActor('user'))
        ->has(ApplicationQuote::factory()->lenderComparison())
        ->create();

    $application->update([
        'status' => (string) ApplicationStatus::closedWon(),
        'stage' => (string) ApplicationStage::closedWon(),
    ]);

    Passport::actingAs($actor);

    postJson(
        uri: route('api.v2.applications.enablement.quotes.loan-details.store', [
            'application' => $application->guid,
            'applicationQuote' => $application->applicationQuotes->first()->id,
        ]),
        data: [
            'lender' => LenderSlug::Plenti,
        ]
    )
        ->assertUnprocessable()
        ->assertValidationFields('application');
});

it('fails with an invalid payload', function () {
    $application = Application::factory()
        ->withLoan()
        ->owned($actor = $this->resolveActor('user'))
        ->has(ApplicationQuote::factory()->lenderComparison())
        ->create();

    Passport::actingAs($actor);

    postJson(
        uri: route('api.v2.applications.enablement.quotes.loan-details.store', [
            'application' => $application->guid,
            'applicationQuote' => $application->applicationQuotes->first()->id,
        ]),
        data: [
            'lender' => 'invalid',
        ],
    )
        ->assertUnprocessable()
        ->assertValidationFields('lender');
});

it('sets the loan actuals based on selected lender comparison data', function () {
    $application = Application::factory()
        ->commercialTrustCompanyTrustee()
        ->owned($actor = $this->resolveActor('user'))
        ->has(ApplicationQuote::factory()->lenderComparison())
        ->create([
            'owner_user_id' => $actor->id,
        ]);

    $application->loan->update([
        'actual_required_loan_amount' => 30499.0,
    ]);

    $lender = Lender::where('slug', LenderSlug::Plenti->value)->firstOrFail();

    Passport::actingAs($actor);

    postJson(
        uri: route('api.v2.applications.enablement.quotes.loan-details.store', [
            'application' => $application->guid,
            'applicationQuote' => $application->applicationQuotes->first()->id,
        ]),
        data: [
            'lender' => LenderSlug::Plenti,
        ]
    )->assertNoContent();

    expect($application->loan->refresh())
        ->actual_lender_id->toBe($lender->id)
        ->actual_required_loan_amount->toBe(30499.0)
        ->other_lender_name->toBe('')
        ->actual_term_months->toBe(72)
        ->actual_balloon->toBe(0.00)
        ->actual_customer_rate->toBe(9.69)
        ->actual_base_rate->toBe(7.69)
        ->actual_broker_commission_inc_gst->toBe(1524.95)
        ->actual_payment_frequency->toBe((string) Frequency::monthly())
        ->actual_monthly_payments->toBe(570.16)
        ->actual_account_fee->toBe(9.90)
        ->actual_broker_fee->toBe(0.00)
        ->actual_bank_fees->toBe(499.00)
        ->actual_other_bank_fees->toBe(0.00)
        ->origination_fee_financed->toBe(true)
        ->bank_fees_financed->toBe(true)
        ->risk_fee_financed->toBe(true)
        ->ppsr_fee_financed->toBe(true)
        ->other_bank_fees_financed->toBe(true);
});

it('sets the loan actuals based on loan calculator data', function () {
    $application = Application::factory()
        ->withLoan([
            'finance_for_business_purposes' => YesNo::Yes->value,
            'actual_required_loan_amount' => 30499.0,
        ])
        ->owned($actor = $this->resolveActor('user'))
        ->has(ApplicationQuote::factory()->loanCalculator())
        ->create([
            'owner_user_id' => $actor->id,
        ]);

    $lender = Lender::where('slug', LenderSlug::Plenti->value)->firstOrFail();

    Passport::actingAs($actor);

    postJson(
        uri: route('api.v2.applications.enablement.quotes.loan-details.store', [
            'application' => $application->guid,
            'applicationQuote' => $application->applicationQuotes->first()->id,
        ]),
        data: [
            'lender' => LenderSlug::Plenti,
            'otherLenderName' => '',
        ]
    )->assertNoContent();

    expect($application->loan->refresh())
        ->actual_lender_id->toBe($lender->id)
        ->actual_required_loan_amount->toBe(30499.0)
        ->other_lender_name->toBe('')
        ->actual_term_months->toBe(60)
        ->actual_balloon->toBe(10000.0)
        ->actual_customer_rate->toBe(9.71)
        ->actual_base_rate->toBe(8.54)
        ->actual_broker_commission_inc_gst->toBe(2200.0)
        ->actual_payment_frequency->toBe((string) Frequency::monthly())
        ->actual_monthly_payments->toBe(1241.71)
        ->actual_account_fee->toBe(0.0)
        ->actual_broker_fee->toBeNull()
        ->actual_payment_terms->toBe((string) PaymentTerm::inArrears())
        ->origination_fee_financed->toBeTrue()
        ->bank_fees_financed->toBeTrue()
        ->risk_fee_financed->toBeTrue()
        ->ppsr_fee_financed->toBeTrue()
        ->other_bank_fees_financed->toBeTrue();
})->group('Calculators', 'AmortisationCalculator');

it('handles when other lender name is provided', function () {
    $application = Application::factory()
        ->withLoan([
            'finance_for_business_purposes' => YesNo::Yes->value,
            'actual_required_loan_amount' => 30499.0,
        ])
        ->owned($actor = $this->resolveActor('user'))
        ->has(ApplicationQuote::factory()->loanCalculator())
        ->create([
            'owner_user_id' => $actor->id,
        ]);

    $lender = Lender::where('slug', LenderSlug::Other->value)->firstOrFail();

    Passport::actingAs($actor);

    postJson(
        uri: route('api.v2.applications.enablement.quotes.loan-details.store', [
            'application' => $application->guid,
            'applicationQuote' => $application->applicationQuotes->first()->id,
        ]),
        data: [
            'lender' => LenderSlug::Other,
            'otherLenderName' => 'Other Lender',
        ]
    )->assertNoContent();

    expect($application->loan->refresh())
        ->actual_lender_id->toBe($lender->id)
        ->actual_required_loan_amount->toBe(30499.0)
        ->other_lender_name->toBe('Other Lender')
        ->actual_term_months->toBe(60)
        ->actual_balloon->toBe(10000.0)
        ->actual_customer_rate->toBe(9.71)
        ->actual_base_rate->toBe(8.54)
        ->actual_broker_commission_inc_gst->toBe(2200.0)
        ->actual_payment_frequency->toBe((string) Frequency::monthly())
        ->actual_monthly_payments->toBe(1241.71)
        ->actual_account_fee->toBe(0.0)
        ->actual_broker_fee->toBeNull()
        ->actual_payment_terms->toBe((string) PaymentTerm::inArrears())
        ->origination_fee_financed->toBeTrue()
        ->bank_fees_financed->toBeTrue()
        ->risk_fee_financed->toBeTrue()
        ->ppsr_fee_financed->toBeTrue()
        ->other_bank_fees_financed->toBeTrue();
})->group('Calculators', 'AmortisationCalculator');
