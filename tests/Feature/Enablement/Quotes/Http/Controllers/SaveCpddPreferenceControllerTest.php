<?php

declare(strict_types=1);

use App\Enums\LenderSlug;
use App\Models\Application\Application;
use App\Models\Application\ApplicationQuote;
use App\Models\Application\CreditProposalDisclosure;
use App\Models\Application\Lender;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\PaymentTerm;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;
use function Pest\Laravel\withoutExceptionHandling;

uses(TenantedTestCase::class);

it('it creates cpdd preferences', function () {
    $application = Application::factory()
        ->withLoan()
        ->owned($actor = $this->resolveActor('user'))
        ->has(ApplicationQuote::factory()->lenderComparison())
        ->create();

    $actor->userSetting->update([
        'bid' => 0,
    ]);

    Passport::actingAs($actor);

    postJson(
        uri: route('api.v2.applications.enablement.quotes.cpdd-preference.store', [
            'application' => $application->guid,
            'applicationQuote' => $application->applicationQuotes->first()->id,
        ]),
        data: [
            'lender' => LenderSlug::Plenti,
            'recommendationReason' => 'Plenti is the primary recommendation as they offer no early repayment fees.',
            'meetsTargetMarketDetermination' => true,
        ]
    )
        ->assertNoContent();

    $lender = Lender::where('slug', LenderSlug::Plenti->value)->firstOrFail();

    expect($application->refresh()->creditProposalDisclosures)->toHaveCount(1);
    expect($application->refresh()->creditProposalDisclosure)
        ->tmd_client_fit->toBeTrue()
        ->tmd_client_recommendation_reason->toBe('Plenti is the primary recommendation as they offer no early repayment fees.')
        ->tmd_client_recommendation_reason_other->toBeNull()
        ->lender_id->toBe($lender->id)
        ->lender_name->toBe($lender->name);
});

it('it updates cpdd preferences', function () {
    $application = Application::factory()
        ->withLoan()
        ->owned($actor = $this->resolveActor('user'))
        ->has(ApplicationQuote::factory()->lenderComparison())
        ->has(CreditProposalDisclosure::factory())
        ->create();

    $actor->userSetting->update([
        'bid' => 0,
    ]);

    Passport::actingAs($actor);

    postJson(
        uri: route('api.v2.applications.enablement.quotes.cpdd-preference.store', [
            'application' => $application->guid,
            'applicationQuote' => $application->applicationQuotes->first()->id,
        ]),
        data: [
            'lender' => LenderSlug::Plenti,
            'recommendationReason' => 'Plenti is the primary recommendation as they offer no early repayment fees.',
            'meetsTargetMarketDetermination' => true,
        ]
    )
        ->assertNoContent();

    $lender = Lender::where('slug', LenderSlug::Plenti->value)->firstOrFail();

    expect($application->refresh()->creditProposalDisclosures)->toHaveCount(1);
    expect($application->refresh()->creditProposalDisclosure)
        ->tmd_client_fit->toBeTrue()
        ->tmd_client_recommendation_reason->toBe('Plenti is the primary recommendation as they offer no early repayment fees.')
        ->tmd_client_recommendation_reason_other->toBeNull()
        ->lender_id->toBe($lender->id)
        ->lender_name->toBe($lender->name);
});

it('it creates cpdd preferences when the existing cpdd preferences are voided', function () {
    $application = Application::factory()
        ->withLoan()
        ->owned($actor = $this->resolveActor('user'))
        ->has(ApplicationQuote::factory()->lenderComparison())
        ->has(CreditProposalDisclosure::factory()->void())
        ->create();

    $actor->userSetting->update([
        'bid' => 0,
    ]);

    Passport::actingAs($actor);

    postJson(
        uri: route('api.v2.applications.enablement.quotes.cpdd-preference.store', [
            'application' => $application->guid,
            'applicationQuote' => $application->applicationQuotes->first()->id,
        ]),
        data: [
            'lender' => LenderSlug::Plenti,
            'recommendationReason' => 'Plenti is the primary recommendation as they offer no early repayment fees.',
            'meetsTargetMarketDetermination' => true,
        ]
    )
        ->assertNoContent();

    $lender = Lender::where('slug', LenderSlug::Plenti->value)->firstOrFail();

    expect($application->refresh()->creditProposalDisclosures)->toHaveCount(2);
    expect($application->refresh()->creditProposalDisclosure)
        ->tmd_client_fit->toBeTrue()
        ->tmd_client_recommendation_reason->toBe('Plenti is the primary recommendation as they offer no early repayment fees.')
        ->tmd_client_recommendation_reason_other->toBeNull()
        ->lender_id->toBe($lender->id)
        ->lender_name->toBe($lender->name);
});

it('fails if the user is a BID broker', function () {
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
        uri: route('api.v2.applications.enablement.quotes.cpdd-preference.store', [
            'application' => $application->guid,
            'applicationQuote' => $application->applicationQuotes->first()->id,
        ]),
        data: [
            'lender' => LenderSlug::Plenti,
            'recommendationReason' => 'Plenti is the primary recommendation as they offer no early repayment fees.',
            'meetsTargetMarketDetermination' => true,
        ]
    )
        ->assertUnprocessable()
        ->assertValidationFields('user');

    expect($application->refresh()->creditProposalDisclosures)->toHaveCount(0);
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

    $actor->userSetting->update([
        'bid' => 0,
    ]);

    Passport::actingAs($actor);

    postJson(
        uri: route('api.v2.applications.enablement.quotes.cpdd-preference.store', [
            'application' => $application->guid,
            'applicationQuote' => $application->applicationQuotes->first()->id,
        ]),
        data: [
            'lender' => LenderSlug::Plenti,
            'recommendationReason' => 'Plenti is the primary recommendation as they offer no early repayment fees.',
            'meetsTargetMarketDetermination' => true,
        ]
    )
        ->assertUnprocessable()
        ->assertValidationFields('application');

    expect($application->refresh()->creditProposalDisclosures)->toHaveCount(0);
});

it('fails if the request has a bad payload', function () {
    $application = Application::factory()
        ->withLoan()
        ->owned($actor = $this->resolveActor('user'))
        ->has(ApplicationQuote::factory()->lenderComparison())
        ->create();

    $actor->userSetting->update([
        'bid' => 0,
    ]);

    Passport::actingAs($actor);

    postJson(
        uri: route('api.v2.applications.enablement.quotes.cpdd-preference.store', [
            'application' => $application->guid,
            'applicationQuote' => $application->applicationQuotes->first()->id,
        ]),
        data: [
            'lender' => 'asdf',
            'recommendationReason' => 1234,
        ]
    )
        ->assertUnprocessable()
        ->assertValidationFields(
            'lender',
            'recommendationReason'
        );

    expect($application->refresh()->creditProposalDisclosures)->toHaveCount(0);
});

it('throws an exception for CPDD preference if the lender is not provided for lender comparison quote', function () {
    withoutExceptionHandling();

    $application = Application::factory()
        ->withLoan()
        ->owned($actor = $this->resolveActor('user'))
        ->has(ApplicationQuote::factory()->lenderComparison())
        ->create();

    $actor->userSetting->update([
        'bid' => 0,
    ]);

    Passport::actingAs($actor);

    postJson(
        uri: route('api.v2.applications.enablement.quotes.cpdd-preference.store', [
            'application' => $application->guid,
            'applicationQuote' => $application->applicationQuotes->first()->id,
        ]),
        data: [
            'lender' => null,
            'recommendationReason' => 'Plenti is the primary recommendation as they offer no early repayment fees.',
            'meetsTargetMarketDetermination' => true,
        ]
    );
})->throws(RuntimeException::class);

it('sets the loan actuals based on lender comparison data', function () {
    $application = Application::factory()
        ->withLoan([
            'actual_required_loan_amount' => 30499.0,
        ])
        ->owned($actor = $this->resolveActor('user'))
        ->has(ApplicationQuote::factory()->lenderComparison())
        ->create();

    $lender = Lender::where('slug', LenderSlug::Plenti->value)->firstOrFail();

    $actor->userSetting->update([
        'bid' => 0,
    ]);

    Passport::actingAs($actor);

    postJson(
        uri: route('api.v2.applications.enablement.quotes.cpdd-preference.store', [
            'application' => $application->guid,
            'applicationQuote' => $application->applicationQuotes->first()->id,
        ]),
        data: [
            'lender' => LenderSlug::Plenti,
            'recommendationReason' => 'Plenti is the primary recommendation as they offer no early repayment fees.',
            'meetsTargetMarketDetermination' => true,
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
        ->withLoan()
        ->owned($actor = $this->resolveActor('user'))
        ->has(ApplicationQuote::factory()->loanCalculator())
        ->create();

    $lender = Lender::where('slug', LenderSlug::Plenti->value)->firstOrFail();

    $actor->userSetting->update([
        'bid' => 0,
    ]);

    Passport::actingAs($actor);

    postJson(
        uri: route('api.v2.applications.enablement.quotes.cpdd-preference.store', [
            'application' => $application->guid,
            'applicationQuote' => $application->applicationQuotes->first()->id,
        ]),
        data: [
            'lender' => LenderSlug::Plenti,
            'recommendationReason' => 'Plenti is the primary recommendation as they offer no early repayment fees.',
            'meetsTargetMarketDetermination' => true,
        ]
    )->assertNoContent();

    expect($application->loan->refresh())
        ->actual_lender_id->toBe($lender->id)
        ->actual_required_loan_amount->toBeNull()
        ->other_lender_name->toBeNull()
        ->actual_term_months->toBe(60)
        ->actual_balloon->toBe(10000.0)
        ->actual_customer_rate->toBe(9.71)
        ->actual_base_rate->toBe(8.54)
        ->actual_broker_commission_inc_gst->toBe(2200.0)
        ->actual_payment_frequency->toBe((string) Frequency::monthly())
        ->actual_monthly_payments->toBe(1241.71)
        ->actual_account_fee->toBe(0.00)
        ->actual_broker_fee->toBeNull()
        ->actual_bank_fees->toBeNull()
        ->actual_risk_fee->toBeNull()
        ->actual_ppsr_fee->toBeNull()
        ->actual_other_bank_fees->toBeNull()
        ->actual_payment_terms->toBe((string) PaymentTerm::inArrears())
        ->origination_fee_financed->toBeTrue()
        ->bank_fees_financed->toBeTrue()
        ->risk_fee_financed->toBeTrue()
        ->ppsr_fee_financed->toBeTrue()
        ->other_bank_fees_financed->toBeTrue();
})->group('Calculators', 'AmortisationCalculator');

it('handles a null lender when setting the loan actuals based on loan calculator data', function () {
    $application = Application::factory()
        ->withLoan()
        ->owned($actor = $this->resolveActor('user'))
        ->has(ApplicationQuote::factory()->loanCalculator())
        ->create();

    $actor->userSetting->update([
        'bid' => 0,
    ]);

    Passport::actingAs($actor);

    postJson(
        uri: route('api.v2.applications.enablement.quotes.cpdd-preference.store', [
            'application' => $application->guid,
            'applicationQuote' => $application->applicationQuotes->first()->id,
        ]),
        data: [
            'lender' => null,
            'recommendationReason' => 'Plenti is the primary recommendation as they offer no early repayment fees.',
            'meetsTargetMarketDetermination' => true,
        ]
    )->assertNoContent();

    expect($application->loan->refresh())
        ->actual_lender_id->toBeNull()
        ->actual_required_loan_amount->toBeNull()
        ->other_lender_name->toBeNull()
        ->actual_term_months->toBe(60)
        ->actual_balloon->toBe(10000.0)
        ->actual_customer_rate->toBe(9.71)
        ->actual_base_rate->toBe(8.54)
        ->actual_broker_commission_inc_gst->toBe(2200.0)
        ->actual_payment_frequency->toBe((string) Frequency::monthly())
        ->actual_monthly_payments->toBe(1241.71)
        ->actual_account_fee->toBe(0.00)
        ->actual_broker_fee->toBeNull()
        ->actual_bank_fees->toBeNull()
        ->actual_risk_fee->toBeNull()
        ->actual_ppsr_fee->toBeNull()
        ->actual_other_bank_fees->toBeNull()
        ->actual_payment_terms->toBe((string) PaymentTerm::inArrears())
        ->origination_fee_financed->toBeTrue()
        ->bank_fees_financed->toBeTrue()
        ->risk_fee_financed->toBeTrue()
        ->ppsr_fee_financed->toBeTrue()
        ->other_bank_fees_financed->toBeTrue();
})->group('Calculators', 'AmortisationCalculator');

it('handles other lender when setting the loan actuals based on loan calculator data', function () {
    $application = Application::factory()
        ->withLoan()
        ->owned($actor = $this->resolveActor('user'))
        ->has(ApplicationQuote::factory()->loanCalculator())
        ->create();

    $lender = Lender::where('slug', LenderSlug::Other->value)->firstOrFail();

    $actor->userSetting->update([
        'bid' => 0,
    ]);

    Passport::actingAs($actor);

    postJson(
        uri: route('api.v2.applications.enablement.quotes.cpdd-preference.store', [
            'application' => $application->guid,
            'applicationQuote' => $application->applicationQuotes->first()->id,
        ]),
        data: [
            'lender' => LenderSlug::Other,
            'otherLenderName' => 'Other Lender',
            'recommendationReason' => 'Plenti is the primary recommendation as they offer no early repayment fees.',
            'meetsTargetMarketDetermination' => true,
        ]
    )->assertNoContent();

    expect($application->loan->refresh())
        ->actual_lender_id->toBe($lender->id)
        ->actual_required_loan_amount->toBeNull()
        ->other_lender_name->toBe('Other Lender')
        ->actual_term_months->toBe(60)
        ->actual_balloon->toBe(10000.0)
        ->actual_customer_rate->toBe(9.71)
        ->actual_base_rate->toBe(8.54)
        ->actual_broker_commission_inc_gst->toBe(2200.0)
        ->actual_payment_frequency->toBe((string) Frequency::monthly())
        ->actual_monthly_payments->toBe(1241.71)
        ->actual_account_fee->toBe(0.00)
        ->actual_broker_fee->toBeNull()
        ->actual_bank_fees->toBeNull()
        ->actual_risk_fee->toBeNull()
        ->actual_ppsr_fee->toBeNull()
        ->actual_other_bank_fees->toBeNull()
        ->actual_payment_terms->toBe((string) PaymentTerm::inArrears())
        ->origination_fee_financed->toBeTrue()
        ->bank_fees_financed->toBeTrue()
        ->risk_fee_financed->toBeTrue()
        ->ppsr_fee_financed->toBeTrue()
        ->other_bank_fees_financed->toBeTrue();
})->group('Calculators', 'AmortisationCalculator');
