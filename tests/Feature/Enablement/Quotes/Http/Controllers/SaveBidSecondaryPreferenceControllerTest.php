<?php

declare(strict_types=1);

use App\Enums\BidLenderType;
use App\Enums\LenderSlug;
use App\Models\Application\Application;
use App\Models\Application\ApplicationQuote;
use App\Models\Application\Lender;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\PaymentTerm;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

it('it saves a secondary bid preference', function () {
    $application = Application::factory()
        ->withLoan()
        ->owned($actor = $this->resolveActor('user'))
        ->has(ApplicationQuote::factory()->lenderComparison())
        ->create();

    Passport::actingAs($actor);

    postJson(
        uri: route('api.v2.applications.enablement.quotes.bid-secondary-preference.store', [
            'application' => $application->guid,
            'applicationQuote' => $application->applicationQuotes->first()->id,
        ]),
        data: [
            'lender' => LenderSlug::Plenti,
            'recommendationReason' => 'Plenti is a great alternative as they also offer no early repayment fee.',
        ]
    )
        ->assertNoContent();

    $lender = Lender::where('slug', LenderSlug::Plenti)->firstOrFail();

    expect($application->refresh()->bid)
        ->alternative_summary->toBe('Plenti is a great alternative as they also offer no early repayment fee.');
    expect($application->refresh()->bid->bidLenders)
        ->toHaveCount(1);
    expect($application->refresh()->bid->bidLenders->first())
        ->lender_type->toBe(BidLenderType::Alternative->value)
        ->lender_name->toBe($lender->name);
});

it('fails if the user is not BID', function () {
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
        uri: route('api.v2.applications.enablement.quotes.bid-secondary-preference.store', [
            'application' => $application->guid,
            'applicationQuote' => $application->applicationQuotes->first()->id,
        ]),
        data: [
            'lender' => LenderSlug::Plenti,
            'recommendationReason' => 'Plenti is a great alternative as they also offer no early repayment fee.',
        ]
    )
        ->assertUnprocessable()
        ->assertValidationFields('user');

    expect($application->refresh()->bid)->toBeNull();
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
        uri: route('api.v2.applications.enablement.quotes.bid-secondary-preference.store', [
            'application' => $application->guid,
            'applicationQuote' => $application->applicationQuotes->first()->id,
        ]),
        data: [
            'lender' => LenderSlug::Plenti,
            'recommendationReason' => 'Plenti is a great alternative as they also offer no early repayment fee.',
        ]
    )
        ->assertUnprocessable()
        ->assertValidationFields('application');

    expect($application->refresh()->bid)->toBeNull();
});

it('fails if the request has a bad payload', function () {
    $application = Application::factory()
        ->withLoan()
        ->owned($actor = $this->resolveActor('user'))
        ->has(ApplicationQuote::factory()->lenderComparison())
        ->create();

    Passport::actingAs($actor);

    postJson(
        uri: route('api.v2.applications.enablement.quotes.bid-secondary-preference.store', [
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

    expect($application->refresh()->bid)->toBeNull();
});

it('allows the recommendationReason to not be set', function () {
    $application = Application::factory()
        ->withLoan()
        ->owned($actor = $this->resolveActor('user'))
        ->has(ApplicationQuote::factory()->lenderComparison())
        ->create();

    Passport::actingAs($actor);

    postJson(
        uri: route('api.v2.applications.enablement.quotes.bid-secondary-preference.store', [
            'application' => $application->guid,
            'applicationQuote' => $application->applicationQuotes->first()->id,
        ]),
        data: [
            'lender' => LenderSlug::Plenti,
        ]
    )
        ->assertNoContent();

    expect($application->refresh()->bid)->not->toBeNull();
});

it('sets the secondary bid lender actuals based on selected lender comparison data', function () {
    $application = Application::factory()
        ->withLoan()
        ->owned($actor = $this->resolveActor('user'))
        ->has(ApplicationQuote::factory()->lenderComparison())
        ->create();

    Passport::actingAs($actor);

    $application->applicationQuotes->first()->lenderComparison->update([
        'payment_terms' => PaymentTerm::inArrears()->value,
    ]);

    postJson(
        uri: route('api.v2.applications.enablement.quotes.bid-secondary-preference.store', [
            'application' => $application->guid,
            'applicationQuote' => $application->applicationQuotes->first()->id,
        ]),
        data: [
            'lender' => LenderSlug::Plenti,
            'recommendationReason' => 'Plenti is a great alternative as they also offer no early repayment fee.',
        ]
    )
        ->assertNoContent();

    $lender = Lender::where('slug', LenderSlug::Plenti)->firstOrFail();

    expect($application->refresh()->bid->bidLenders->first())
        ->lender_type->toBe(BidLenderType::Alternative->value)
        ->lender_name->toBe($lender->name)
        ->loan_term->toBe('72')
        ->balloon_amount->toBe('0.00')
        ->required_loan_amount->toBe('4000.00')
        ->total_loan_amount->toBe('30499.00')
        ->origination_fee->toBe('0.00')
        ->establishment_fee->toBe('499.00')
        ->risk_fee->toBe('499.00')
        ->ppsr_fee->toBe('0.00')
        ->monthly_account_fee->toBe('9.90')
        ->payment_terms->toBe(PaymentTerm::inArrears()->value)
        ->base_rate->toBe('7.69')
        ->customer_rate->toBe('9.69')
        ->brokerage_commission->toBe('1524.95')
        ->total_commission->toBe('1524.95')
        ->monthly_payment->toBe('570.16');
});

it('sets the secondary bid lender actuals based on loan calculator data', function () {
    $application = Application::factory()
        ->withLoan()
        ->owned($actor = $this->resolveActor('user'))
        ->has(ApplicationQuote::factory()->loanCalculator())
        ->create();

    Passport::actingAs($actor);

    postJson(
        uri: route('api.v2.applications.enablement.quotes.bid-secondary-preference.store', [
            'application' => $application->guid,
            'applicationQuote' => $application->applicationQuotes->first()->id,
        ]),
        data: [
            'lender' => LenderSlug::Plenti,
            'recommendationReason' => 'Plenti is a great alternative as they also offer no early repayment fee.',
        ]
    )
        ->assertNoContent();

    $lender = Lender::where('slug', LenderSlug::Plenti)->firstOrFail();

    expect($application->refresh()->bid->bidLenders->first())
        ->lender_type->toBe(BidLenderType::Alternative->value)
        ->lender_name->toBe($lender->name)
        ->loan_term->toBe('60')
        ->balloon_amount->toBe('10000.00')
        ->required_loan_amount->toBe('67000.00')
        ->total_loan_amount->toBe('67000.00')
        ->origination_fee->toBe('2000.00')
        ->establishment_fee->toBe('0.00')
        ->risk_fee->toBeNull()
        ->ppsr_fee->toBeNull()
        ->monthly_account_fee->toBe('0.00')
        ->payment_terms->toBe((string) PaymentTerm::inArrears())
        ->base_rate->toBe('8.54')
        ->customer_rate->toBe('9.71')
        ->brokerage_commission->toBe('2000.00')
        ->total_commission->toBe('2000.00')
        ->monthly_payment->toBe('1241.71');
});

it('handles a null lender for secondary bid submission', function () {
    $application = Application::factory()
        ->withLoan()
        ->owned($actor = $this->resolveActor('user'))
        ->has(ApplicationQuote::factory()->loanCalculator())
        ->create();

    Passport::actingAs($actor);

    postJson(
        uri: route('api.v2.applications.enablement.quotes.bid-secondary-preference.store', [
            'application' => $application->guid,
            'applicationQuote' => $application->applicationQuotes->first()->id,
        ]),
        data: [
            'lender' => null,
            'recommendationReason' => 'I do not want a lender but I want to save this preference for some reason.',
        ]
    )
        ->assertNoContent();

    expect($application->refresh()->bid->bidLenders->first())
        ->lender_type->toBe(BidLenderType::Alternative->value)
        ->lender_name->toBeNull()
        ->loan_term->toBe('60')
        ->balloon_amount->toBe('10000.00')
        ->required_loan_amount->toBe('67000.00')
        ->total_loan_amount->toBe('67000.00')
        ->origination_fee->toBe('2000.00')
        ->establishment_fee->toBe('0.00')
        ->risk_fee->toBeNull()
        ->ppsr_fee->toBeNull()
        ->monthly_account_fee->toBe('0.00')
        ->payment_terms->toBe((string) PaymentTerm::inArrears())
        ->base_rate->toBe('8.54')
        ->customer_rate->toBe('9.71')
        ->brokerage_commission->toBe('2000.00')
        ->total_commission->toBe('2000.00')
        ->monthly_payment->toBe('1241.71');
});

it('handles a other lender name for secondary bid submission', function () {
    $application = Application::factory()
        ->withLoan()
        ->owned($actor = $this->resolveActor('user'))
        ->has(ApplicationQuote::factory()->loanCalculator())
        ->create();

    Passport::actingAs($actor);

    postJson(
        uri: route('api.v2.applications.enablement.quotes.bid-secondary-preference.store', [
            'application' => $application->guid,
            'applicationQuote' => $application->applicationQuotes->first()->id,
        ]),
        data: [
            'lender' => LenderSlug::Other,
            'otherLenderName' => 'Some other lender',
            'recommendationReason' => 'I do not want a lender but I want to save this preference for some reason.',
        ]
    )
        ->assertNoContent();

    expect($application->refresh()->bid->bidLenders->first())
        ->lender_type->toBe(BidLenderType::Alternative->value)
        ->lender_name->toBe('Some other lender')
        ->loan_term->toBe('60')
        ->balloon_amount->toBe('10000.00')
        ->required_loan_amount->toBe('67000.00')
        ->total_loan_amount->toBe('67000.00')
        ->origination_fee->toBe('2000.00')
        ->establishment_fee->toBe('0.00')
        ->risk_fee->toBeNull()
        ->ppsr_fee->toBeNull()
        ->monthly_account_fee->toBe('0.00')
        ->payment_terms->toBe((string) PaymentTerm::inArrears())
        ->base_rate->toBe('8.54')
        ->customer_rate->toBe('9.71')
        ->brokerage_commission->toBe('2000.00')
        ->total_commission->toBe('2000.00')
        ->monthly_payment->toBe('1241.71');
});
