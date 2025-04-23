<?php

declare(strict_types=1);

use App\Enablement\Quotes\Enums\ClientRecommendationReason;
use App\Enums\BidLenderType;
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
use function Pest\Laravel\withoutExceptionHandling;

uses(TenantedTestCase::class);

it('saves a primary bid preference lender comparison', function () {
    $application = Application::factory()
        ->withLoan()
        ->owned($actor = $this->resolveActor('user'))
        ->has(ApplicationQuote::factory()->lenderComparison())
        ->create();

    Passport::actingAs($actor);

    postJson(
        uri: route('api.v2.applications.enablement.quotes.bid-preference.store', [
            'application' => $application->guid,
            'applicationQuote' => $application->applicationQuotes->first()->id,
        ]),
        data: [
            'lender' => LenderSlug::Plenti,
            'cost' => 'cost value',
            'customerStatedPriorities' => 'priorities value',
            'customerStatedNeedsAndObjectives' => 'objectives value',
            'customerPersonalCircumstances' => 'circumstances value',
            'otherRationaleOrComments' => 'comments value',
            'meetsTargetMarketDetermination' => true,
            'whyCustomerDoesNotMeetTargetMarket' => 'recommendation reason',
        ]
    )
        ->assertNoContent();

    $lender = Lender::where('slug', LenderSlug::Plenti)->firstOrFail();

    expect($application->refresh()->bid)
        ->recommendation_cost->toBe('cost value')
        ->recommendation_priorities->toBe('priorities value')
        ->recommendation_needs_objectives->toBe('objectives value')
        ->recommendation_circumstances->toBe('circumstances value')
        ->recommendation_other->toBe('comments value')
        ->tmd_client_fit->toBe(YesNo::Yes->value)
        ->tmd_client_recommendation_reason_other->toBeNull();
    expect($application->refresh()->bid->bidLenders)
        ->toHaveCount(1);
    expect($application->refresh()->bid->bidLenders->first())
        ->lender_type->toBe(BidLenderType::Primary->value);
    expect($application->loan)
        ->actual_lender_id->toBe($lender->id);
});

it('saves a primary bid preference when the tmd fit is no', function () {
    $application = Application::factory()
        ->withLoan()
        ->owned($actor = $this->resolveActor('user'))
        ->has(ApplicationQuote::factory()->lenderComparison())
        ->create();

    Passport::actingAs($actor);

    postJson(
        uri: route('api.v2.applications.enablement.quotes.bid-preference.store', [
            'application' => $application->guid,
            'applicationQuote' => $application->applicationQuotes->first()->id,
        ]),
        data: [
            'lender' => LenderSlug::Plenti,
            'cost' => 'cost value',
            'customerStatedPriorities' => 'priorities value',
            'customerStatedNeedsAndObjectives' => 'objectives value',
            'customerPersonalCircumstances' => 'circumstances value',
            'otherRationaleOrComments' => 'comments value',
            'meetsTargetMarketDetermination' => false,
            'whyCustomerDoesNotMeetTargetMarket' => 'recommendation reason',
        ]
    )
        ->assertNoContent();

    $lender = Lender::where('slug', LenderSlug::Plenti)->firstOrFail();

    expect($application->refresh()->bid)
        ->tmd_client_fit->toBe(YesNo::No->value)
        ->tmd_client_recommendation_reason_other->toBe('recommendation reason');
    expect($application->refresh()->bid->bidLenders)
        ->toHaveCount(1);
    expect($application->refresh()->bid->bidLenders->first())
        ->lender_type->toBe(BidLenderType::Primary->value);
    expect($application->loan)
        ->actual_lender_id->toBe($lender->id);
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
        uri: route('api.v2.applications.enablement.quotes.bid-preference.store', [
            'application' => $application->guid,
            'applicationQuote' => $application->applicationQuotes->first()->id,
        ]),
        data: [
            'lender' => LenderSlug::Plenti,
            'cost' => 'cost value',
            'customerStatedPriorities' => 'priorities value',
            'customerStatedNeedsAndObjectives' => 'objectives value',
            'customerPersonalCircumstances' => 'circumstances value',
            'otherRationaleOrComments' => 'comments value',
            'meetsTargetMarketDetermination' => true,
            'recommendationReason' => ClientRecommendationReason::ClientRequested->value,
        ]
    )
        ->assertUnprocessable()
        ->assertValidationFields('user');

    expect($application->refresh()->bid)->toBeNull();
});

it('throws an exception if the lender is not provided for lender comparison quote', function () {
    withoutExceptionHandling();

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
        uri: route('api.v2.applications.enablement.quotes.bid-preference.store', [
            'application' => $application->guid,
            'applicationQuote' => $application->applicationQuotes->first()->id,
        ]),
        data: [
            'lender' => null,
            'cost' => 'cost value',
            'customerStatedPriorities' => 'priorities value',
            'customerStatedNeedsAndObjectives' => 'objectives value',
            'customerPersonalCircumstances' => 'circumstances value',
            'otherRationaleOrComments' => 'comments value',
            'meetsTargetMarketDetermination' => true,
            'recommendationReason' => ClientRecommendationReason::ClientRequested->value,
        ]
    );
})->throws(RuntimeException::class);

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
        uri: route('api.v2.applications.enablement.quotes.bid-preference.store', [
            'application' => $application->guid,
            'applicationQuote' => $application->applicationQuotes->first()->id,
        ]),
        data: [
            'lender' => LenderSlug::Plenti,
            'cost' => 'cost value',
            'customerStatedPriorities' => 'priorities value',
            'customerStatedNeedsAndObjectives' => 'objectives value',
            'customerPersonalCircumstances' => 'circumstances value',
            'otherRationaleOrComments' => 'comments value',
            'meetsTargetMarketDetermination' => true,
        ]
    )
        ->assertUnprocessable()
        ->assertValidationFields('application');

    expect($application->refresh()->bid)->toBeNull();
});

it('allows an empty payload to be passed', function () {
    $application = Application::factory()
        ->withLoan()
        ->owned($actor = $this->resolveActor('user'))
        ->has(ApplicationQuote::factory()->lenderComparison())
        ->create();

    Passport::actingAs($actor);

    postJson(
        uri: route('api.v2.applications.enablement.quotes.bid-preference.store', [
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

it('fails with an invalid payload', function () {
    $application = Application::factory()
        ->withLoan()
        ->owned($actor = $this->resolveActor('user'))
        ->has(ApplicationQuote::factory()->lenderComparison())
        ->create();

    Passport::actingAs($actor);

    postJson(
        uri: route('api.v2.applications.enablement.quotes.bid-preference.store', [
            'application' => $application->guid,
            'applicationQuote' => $application->applicationQuotes->first()->id,
        ]),
        data: [
            'lender' => 'asdf',
            'cost' => 1234,
            'customerStatedPriorities' => 1234,
            'customerStatedNeedsAndObjectives' => 1234,
            'customerPersonalCircumstances' => 1234,
            'otherRationaleOrComments' => 1234,
            'meetsTargetMarketDetermination' => 'Maybe',
        ],
    )
        ->assertUnprocessable()
        ->assertValidationFields(
            'lender',
            'cost',
            'customerStatedPriorities',
            'customerStatedNeedsAndObjectives',
            'customerPersonalCircumstances',
            'otherRationaleOrComments',
            'meetsTargetMarketDetermination',
        );

    expect($application->refresh()->bid)->toBeNull();
});

it('sets the loan actuals based on selected lender comparison data', function () {
    $application = Application::factory()
        ->withLoan([
            'actual_required_loan_amount' => 30499.0,
        ])
        ->owned($actor = $this->resolveActor('user'))
        ->has(ApplicationQuote::factory()->lenderComparison())
        ->create();

    $lender = Lender::where('slug', LenderSlug::Plenti->value)->firstOrFail();

    $actor->userSetting->update([
        'bid' => 1,
    ]);

    $application->applicationQuotes->first()->lenderComparison->update([
        'payment_terms' => PaymentTerm::inArrears()->value,
    ]);

    Passport::actingAs($actor);

    postJson(
        uri: route('api.v2.applications.enablement.quotes.bid-preference.store', [
            'application' => $application->guid,
            'applicationQuote' => $application->applicationQuotes->first()->id,
        ]),
        data: [
            'lender' => LenderSlug::Plenti,
            'cost' => 'cost value',
            'customerStatedPriorities' => 'priorities value',
            'customerStatedNeedsAndObjectives' => 'objectives value',
            'customerPersonalCircumstances' => 'circumstances value',
            'otherRationaleOrComments' => 'comments value',
            'meetsTargetMarketDetermination' => true,
            'recommendationReason' => ClientRecommendationReason::ClientRequested->value,
            'whyCustomerDoesNotMeetTargetMarket' => 'recommendation reason',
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
        ->other_bank_fees_financed->toBe(true)
        ->actual_risk_fee->toBe(499.00)
        ->actual_ppsr_fee->toBe(0.00)
        ->actual_payment_terms->toBe(PaymentTerm::inArrears()->value);
});

it('sets the loan actuals based on loan calculator data', function () {
    $application = Application::factory()
        ->withLoan()
        ->owned($actor = $this->resolveActor('user'))
        ->has(ApplicationQuote::factory()->loanCalculator())
        ->create();

    $lender = Lender::where('slug', LenderSlug::Plenti->value)->firstOrFail();

    $actor->userSetting->update([
        'bid' => 1,
    ]);

    Passport::actingAs($actor);

    postJson(
        uri: route('api.v2.applications.enablement.quotes.bid-preference.store', [
            'application' => $application->guid,
            'applicationQuote' => $application->applicationQuotes->first()->id,
        ]),
        data: [
            'lender' => LenderSlug::Plenti,
            'cost' => 'cost value',
            'customerStatedPriorities' => 'priorities value',
            'customerStatedNeedsAndObjectives' => 'objectives value',
            'customerPersonalCircumstances' => 'circumstances value',
            'otherRationaleOrComments' => 'comments value',
            'meetsTargetMarketDetermination' => true,
            'recommendationReason' => ClientRecommendationReason::ClientRequested->value,
            'whyCustomerDoesNotMeetTargetMarket' => 'recommendation reason',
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

it('handles null lender when setting the loan actuals based on loan calculator data', function () {
    $application = Application::factory()
        ->withLoan()
        ->owned($actor = $this->resolveActor('user'))
        ->has(ApplicationQuote::factory()->loanCalculator())
        ->create();

    $actor->userSetting->update([
        'bid' => 1,
    ]);

    Passport::actingAs($actor);

    postJson(
        uri: route('api.v2.applications.enablement.quotes.bid-preference.store', [
            'application' => $application->guid,
            'applicationQuote' => $application->applicationQuotes->first()->id,
        ]),
        data: [
            'lender' => null,
            'cost' => 'cost value',
            'customerStatedPriorities' => 'priorities value',
            'customerStatedNeedsAndObjectives' => 'objectives value',
            'customerPersonalCircumstances' => 'circumstances value',
            'otherRationaleOrComments' => 'comments value',
            'meetsTargetMarketDetermination' => true,
            'recommendationReason' => ClientRecommendationReason::ClientRequested->value,
            'whyCustomerDoesNotMeetTargetMarket' => 'recommendation reason',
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

it('handles setting of another lender when setting the loan actuals based on loan calculator data', function () {
    $application = Application::factory()
        ->withLoan()
        ->owned($actor = $this->resolveActor('user'))
        ->has(ApplicationQuote::factory()->loanCalculator())
        ->create();

    $lender = Lender::where('slug', LenderSlug::Other->value)->firstOrFail();

    $actor->userSetting->update([
        'bid' => 1,
    ]);

    Passport::actingAs($actor);

    postJson(
        uri: route('api.v2.applications.enablement.quotes.bid-preference.store', [
            'application' => $application->guid,
            'applicationQuote' => $application->applicationQuotes->first()->id,
        ]),
        data: [
            'lender' => LenderSlug::Other,
            'otherLenderName' => 'Other Lender',
            'cost' => 'cost value',
            'customerStatedPriorities' => 'priorities value',
            'customerStatedNeedsAndObjectives' => 'objectives value',
            'customerPersonalCircumstances' => 'circumstances value',
            'otherRationaleOrComments' => 'comments value',
            'meetsTargetMarketDetermination' => true,
            'recommendationReason' => ClientRecommendationReason::ClientRequested->value,
            'whyCustomerDoesNotMeetTargetMarket' => 'recommendation reason',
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
