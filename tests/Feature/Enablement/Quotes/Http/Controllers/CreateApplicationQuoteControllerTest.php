<?php

declare(strict_types=1);

use App\Box\Jobs\CreateFoldersForApplication;
use App\Enums\QuoteSourceType;
use App\Models\Application\Application;
use App\NodifiCRM\Jobs\SyncTRODataToNodifiCrm;
use Illuminate\Support\Facades\Queue;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

it('creates a lender comparison', function () {
    $application = Application::factory()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    Passport::actingAs($actor);

    postJson(
        uri: route('api.v2.applications.enablement.quotes.store', [
            'application' => $application->guid,
        ]),
        data: [
            'type' => QuoteSourceType::LenderComparison->value,
        ]
    )->assertCreated();

    expect($application->applicationQuotes)->toHaveCount(1);
    expect($application->applicationQuotes->first()->lenderComparison)->not->toBeNull();
    expect($application->applicationQuotes->first()->loanCalculator)->toBeNull();
});

it('creates a loan calculator', function () {
    Queue::fake([
        CreateFoldersForApplication::class,
        SyncTRODataToNodifiCrm::class,
    ]);

    $application = Application::factory()->commercialEntity()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    Passport::actingAs($actor);

    postJson(
        uri: route('api.v2.applications.enablement.quotes.store', [
            'application' => $application->guid,
        ]),
        data: [
            'type' => QuoteSourceType::LoanCalculator->value,
        ]
    )->assertCreated();

    expect($application->applicationQuotes)->toHaveCount(1);
    expect($application->applicationQuotes->first()->loanCalculator)->not->toBeNull();
    expect($application->applicationQuotes->first()->lenderComparison)->toBeNull();
});

it('validates the type', function () {
    $application = Application::factory()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    Passport::actingAs($actor);

    postJson(
        uri: route('api.v2.applications.enablement.quotes.store', [
            'application' => $application->guid,
        ]),
        data: [
            'type' => 'cvffefe',
        ]
    )
        ->assertUnprocessable()
        ->assertValidationFields('type');

    expect($application->applicationQuotes)->toBeEmpty();
});

it('fails when attempting to create a loan comparison for a personal loan application', function () {
    $application = Application::factory()->withLoanSelectedLenderPlentiPersonal()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    Passport::actingAs($actor);

    postJson(
        uri: route('api.v2.applications.enablement.quotes.store', [
            'application' => $application->guid,
        ]),
        data: [
            'type' => QuoteSourceType::LenderComparison->value,
        ]
    )
        ->assertUnprocessable();

    expect($application->applicationQuotes)->toBeEmpty();
});
