<?php

declare(strict_types=1);

use App\Enums\BidLenderType;
use App\Enums\LenderSlug;
use App\Models\Application\Application;
use App\Models\Application\ApplicationQuote;
use App\Models\Application\Lender;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

it('it saves a secondary bid preference', function () {
    $application = Application::factory()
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
        uri: route('api.v2.applications.enablement.quotes.bid-secondary-preference.store', [
            'application' => $application->guid,
            'applicationQuote' => $application->applicationQuotes->first()->id,
        ]),
        data: [
            'lender' => LenderSlug::Plenti,
            'recommendationReason' => 'Plenti is a great alternative as they also offer no early repayment fee.',
        ]
    )
        ->assertBadRequest()
        ->assertValidationFields('application');

    expect($application->refresh()->bid)->toBeNull();
});

it('fails if the request has a bad payload', function () {
    $application = Application::factory()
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
        ->assertBadRequest()
        ->assertValidationFields(
            'lender',
            'recommendationReason'
        );

    expect($application->refresh()->bid)->toBeNull();
});
