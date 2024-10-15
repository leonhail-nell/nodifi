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
use App\Nodifi\Enum\Values\PaymentTerm;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

it('saves a primary bid preference lender comparison', function () {
    $application = Application::factory()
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
            'recommendationReason' => ClientRecommendationReason::ClientRequested->value,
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
        ->tmd_client_recommendation_reason->toBe(ClientRecommendationReason::ClientRequested->value)
        ->tmd_client_recommendation_reason_other->toBeNull();
    expect($application->refresh()->bid->bidLenders)
        ->toHaveCount(1);
    expect($application->refresh()->bid->bidLenders->first())
        ->lender_type->toBe(BidLenderType::Primary->value)
        ->lender_name->toBe($lender->name);
});

it('saves a primary bid preference when the tmd fit is no', function () {
    $application = Application::factory()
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
            'recommendationReason' => ClientRecommendationReason::Other->value,
            'whyCustomerDoesNotMeetTargetMarket' => 'recommendation reason',
        ]
    )
        ->assertNoContent();

    $lender = Lender::where('slug', LenderSlug::Plenti)->firstOrFail();

    expect($application->refresh()->bid)
        ->tmd_client_fit->toBe(YesNo::No->value)
        ->tmd_client_recommendation_reason->toBe(ClientRecommendationReason::Other->value)
        ->tmd_client_recommendation_reason_other->toBe('recommendation reason');
    expect($application->refresh()->bid->bidLenders)
        ->toHaveCount(1);
    expect($application->refresh()->bid->bidLenders->first())
        ->lender_type->toBe(BidLenderType::Primary->value)
        ->lender_name->toBe($lender->name);
});

it('fails if the user is not BID', function () {
    $application = Application::factory()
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
        ->assertBadRequest()
        ->assertValidationFields('user');

    expect($application->refresh()->bid)->toBeNull();
});

it('fails if the application is closed', function () {
    $application = Application::factory()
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
            'recommendationReason' => ClientRecommendationReason::ClientRequested->value,
        ]
    )
        ->assertBadRequest()
        ->assertValidationFields('application');

    expect($application->refresh()->bid)->toBeNull();
});

it('fails with an invalid payload', function (array $payload, array $expectedFields) {
    $application = Application::factory()
        ->owned($actor = $this->resolveActor('user'))
        ->has(ApplicationQuote::factory()->lenderComparison())
        ->create();

    Passport::actingAs($actor);

    postJson(
        uri: route('api.v2.applications.enablement.quotes.bid-preference.store', [
            'application' => $application->guid,
            'applicationQuote' => $application->applicationQuotes->first()->id,
        ]),
        data: $payload
    )
        ->assertBadRequest()
        ->assertValidationFields(...$expectedFields);

    expect($application->refresh()->bid)->toBeNull();
})->with([
    'bad fields' => [
        [
            'lender' => 'asdf',
            'cost' => 1234,
            'customerStatedPriorities' => 1234,
            'customerStatedNeedsAndObjectives' => 1234,
            'customerPersonalCircumstances' => 1234,
            'otherRationaleOrComments' => 1234,
            'meetsTargetMarketDetermination' => 'Maybe',
            'recommendationReason' => 'foobar',
        ],
        [
            'lender',
            'cost',
            'customerStatedPriorities',
            'customerStatedNeedsAndObjectives',
            'customerPersonalCircumstances',
            'otherRationaleOrComments',
            'meetsTargetMarketDetermination',
            'recommendationReason',
        ],
    ],
    'missing whyCustomerDoesNotMeetTargetMarket fields' => [
        [
            'lender' => LenderSlug::Plenti->value,
            'cost' => 'cost value',
            'customerStatedPriorities' => 'priorities value',
            'customerStatedNeedsAndObjectives' => 'objectives value',
            'customerPersonalCircumstances' => 'circumstances value',
            'otherRationaleOrComments' => 'comments value',
            'meetsTargetMarketDetermination' => false,
            'recommendationReason' => ClientRecommendationReason::ClientRequested->value,
        ],
        [
            'whyCustomerDoesNotMeetTargetMarket',
        ],
    ],
]);

it('maps lender comparison data', function () {
    $application = Application::factory()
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
            'recommendationReason' => ClientRecommendationReason::ClientRequested->value,
            'whyCustomerDoesNotMeetTargetMarket' => 'recommendation reason',
        ]
    )
        ->assertNoContent();

    $lender = Lender::where('slug', LenderSlug::Plenti)->firstOrFail();

    expect($application->refresh()->bid->bidLenders->first())
        ->lender_type->toBe(BidLenderType::Primary->value)
        ->lender_name->toBe($lender->name)
        ->loan_term->toBe('72')
        ->balloon_amount->toBe('0.00')
        ->required_loan_amount->toBe('4000.00')
        ->total_loan_amount->toBe('30499.00')
        ->origination_fee->toBe('0.00')
        ->establishment_fee->toBe('499.00')
        ->risk_fee->toBe('0.00')
        ->ppsr_fee->toBe('0.00')
        ->monthly_account_fee->toBe('9.90')
        ->payment_terms->toBeNull()
        ->base_rate->toBe('7.69')
        ->customer_rate->toBe('9.69')
        ->brokerage_commission->toBe('1524.95')
        ->total_commission->toBe('1524.95')
        ->monthly_payment->toBe('570.16');
});

it('maps loan calculator data', function () {
    $application = Application::factory()
        ->owned($actor = $this->resolveActor('user'))
        ->has(ApplicationQuote::factory()->loanCalculator())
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
            'recommendationReason' => ClientRecommendationReason::ClientRequested->value,
            'whyCustomerDoesNotMeetTargetMarket' => 'recommendation reason',
        ]
    )
        ->assertNoContent();

    $lender = Lender::where('slug', LenderSlug::Plenti)->firstOrFail();

    expect($application->refresh()->bid->bidLenders->first())
        ->lender_type->toBe(BidLenderType::Primary->value)
        ->lender_name->toBe($lender->name)
        ->loan_term->toBe('60')
        ->balloon_amount->toBe('10000.00')
        ->required_loan_amount->toBe('65000.00')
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
