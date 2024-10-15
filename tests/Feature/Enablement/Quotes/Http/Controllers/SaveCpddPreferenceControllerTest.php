<?php

declare(strict_types=1);

use App\Enums\LenderSlug;
use App\Models\Application\Application;
use App\Models\Application\ApplicationQuote;
use App\Models\Application\CreditProposalDisclosure;
use App\Models\Application\Lender;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

it('it creates cpdd preferences', function () {
    $application = Application::factory()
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
        ]
    )
        ->assertNoContent();

    $lender = Lender::where('slug', LenderSlug::Plenti->value)->firstOrFail();

    expect($application->refresh()->creditProposalDisclosures)->toHaveCount(1);
    expect($application->refresh()->creditProposalDisclosure)
        ->tmd_client_fit->toBeTrue()
        ->tmd_client_recommendation_reason->toBe('Plenti is the primary recommendation as they offer no early repayment fees.')
        ->lender_id->toBe($lender->id)
        ->lender_name->toBe($lender->name);
});

it('it updates cpdd preferences', function () {
    $application = Application::factory()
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
        ]
    )
        ->assertNoContent();

    $lender = Lender::where('slug', LenderSlug::Plenti->value)->firstOrFail();

    expect($application->refresh()->creditProposalDisclosures)->toHaveCount(1);
    expect($application->refresh()->creditProposalDisclosure)
        ->tmd_client_fit->toBeTrue()
        ->tmd_client_recommendation_reason->toBe('Plenti is the primary recommendation as they offer no early repayment fees.')
        ->lender_id->toBe($lender->id)
        ->lender_name->toBe($lender->name);
});

it('it creates cpdd preferences when the existing cpdd preferences are voided', function () {
    $application = Application::factory()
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
        ]
    )
        ->assertNoContent();

    $lender = Lender::where('slug', LenderSlug::Plenti->value)->firstOrFail();

    expect($application->refresh()->creditProposalDisclosures)->toHaveCount(2);
    expect($application->refresh()->creditProposalDisclosure)
        ->tmd_client_fit->toBeTrue()
        ->tmd_client_recommendation_reason->toBe('Plenti is the primary recommendation as they offer no early repayment fees.')
        ->lender_id->toBe($lender->id)
        ->lender_name->toBe($lender->name);
});

it('fails if the user is a BID broker', function () {
    $application = Application::factory()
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
        ]
    )
        ->assertBadRequest()
        ->assertValidationFields('user');

    expect($application->refresh()->creditProposalDisclosures)->toHaveCount(0);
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
        ]
    )
        ->assertBadRequest()
        ->assertValidationFields('application');

    expect($application->refresh()->creditProposalDisclosures)->toHaveCount(0);
});

it('fails if the request has a bad payload', function () {
    $application = Application::factory()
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
        ->assertBadRequest()
        ->assertValidationFields(
            'lender',
            'recommendationReason'
        );

    expect($application->refresh()->creditProposalDisclosures)->toHaveCount(0);
});
