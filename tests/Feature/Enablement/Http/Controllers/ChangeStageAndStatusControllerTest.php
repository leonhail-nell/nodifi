<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use Carbon\CarbonImmutable;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\patchJson;
use function PHPUnit\Framework\assertEquals;

uses(TenantedTestCase::class);

beforeEach(function () {
    test()->travelTo('2025-06-17');
});

it('changes the stage and status of an application', function () {
    $application = Application::factory()->targetNone()->create([
        'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
    ]);

    Passport::actingAs($actor);

    patchJson(
        uri: route('api.v2.applications.enablement.change-stage-and-status', [
            'application' => $application->guid,
        ]),
        data: [
            'status' => (string) ApplicationStatus::closedLost(),
            'stage' => (string) ApplicationStage::lost(),
        ]
    )
        ->assertNoContent();

    assertEquals((string) ApplicationStatus::closedLost(), $application->refresh()->status);
    assertEquals((string) ApplicationStage::lost(), $application->stage);
});

it('validates the payload', function () {
    $application = Application::factory()->targetNone()->create([
        'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
    ]);

    Passport::actingAs($actor);

    patchJson(
        uri: route('api.v2.applications.enablement.change-stage-and-status', [
            'application' => $application->guid,
        ]),
        data: [
            'status' => 'Not A Status',
            'stage' => 'Not A Stage',
        ]
    )
        ->assertUnprocessable()
        ->assertValidationFields(
            'status',
            'stage'
        );
});

it('changes the application settlement date', function () {
    $application = Application::factory()->targetNone()->create([
        'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
    ]);

    Passport::actingAs($actor);

    patchJson(
        uri: route('api.v2.applications.enablement.change-stage-and-status', [
            'application' => $application->guid,
        ]),
        data: [
            'status' => (string) ApplicationStatus::closedWon(),
            'stage' => (string) ApplicationStage::closedWon(),
            'settlementDate' => '10-06-2025',
        ]
    )
        ->assertNoContent();

    assertEquals((string) ApplicationStatus::closedWon(), $application->refresh()->status);
    assertEquals((string) ApplicationStage::closedWon(), $application->stage);
    assertEquals(new CarbonImmutable('10-06-2025'), $application->settlement_date);
});

it('sets the application settlement date to today when stage and status is Closed Won', function () {
    $application = Application::factory()->targetNone()->create([
        'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
    ]);

    Passport::actingAs($actor);

    patchJson(
        uri: route('api.v2.applications.enablement.change-stage-and-status', [
            'application' => $application->guid,
        ]),
        data: [
            'status' => (string) ApplicationStatus::closedWon(),
            'stage' => (string) ApplicationStage::closedWon(),
        ]
    )
        ->assertNoContent();

    assertEquals((string) ApplicationStatus::closedWon(), $application->refresh()->status);
    assertEquals((string) ApplicationStage::closedWon(), $application->stage);
    assertEquals(new CarbonImmutable('17-06-2025'), $application->settlement_date);
});

it('sets the application settlement date to null when stage and status is not Closed Won', function () {
    $application = Application::factory()->targetNone()->create([
        'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
    ]);

    Passport::actingAs($actor);

    patchJson(
        uri: route('api.v2.applications.enablement.change-stage-and-status', [
            'application' => $application->guid,
        ]),
        data: [
            'status' => (string) ApplicationStatus::closedLost(),
            'stage' => (string) ApplicationStage::closedLost(),
        ]
    )
        ->assertNoContent();

    assertEquals((string) ApplicationStatus::closedLost(), $application->refresh()->status);
    assertEquals((string) ApplicationStage::closedLost(), $application->stage);
    expect($application->settlement_date)->toBeNull();
});

it('wont accept if the application settlement date is a future date', function () {
    $application = Application::factory()->targetNone()->create([
        'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
    ]);

    Passport::actingAs($actor);

    patchJson(
        uri: route('api.v2.applications.enablement.change-stage-and-status', [
            'application' => $application->guid,
        ]),
        data: [
            'status' => (string) ApplicationStatus::closedWon(),
            'stage' => (string) ApplicationStage::closedWon(),
            'settlementDate' => '20-06-2025',
        ]
    )
        ->assertJsonFragment([
            'settlementDate' => ['The settlement date field must be a date before or equal to tomorrow.'],
        ])
        ->assertUnprocessable()
        ->assertValidationFields(
            'settlementDate'
        );
});

it('allows today as a settlement date', function () {
    $originalTz = config('app.timezone');

    date_default_timezone_set('Australia/Adelaide');
    config(['app.timezone' => 'Australia/Adelaide']);
    Date::setTestNow('2026-03-04 14:31:00');

    $application = Application::factory()->targetNone()->create([
        'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
    ]);

    Passport::actingAs($actor);

    patchJson(
        uri: route('api.v2.applications.enablement.change-stage-and-status', [
            'application' => $application->guid,
        ]),
        data: [
            'status' => (string) ApplicationStatus::closedWon(),
            'stage' => (string) ApplicationStage::closedWon(),
            'settlementDate' => '2026-03-04T00:00:00.000Z',
        ]
    )
        ->assertNoContent();

    expect($application->refresh()->settlement_date->format('Y-m-d'))->toBe('2026-03-04');

    date_default_timezone_set($originalTz);
    config(['app.timezone' => $originalTz]);
});
