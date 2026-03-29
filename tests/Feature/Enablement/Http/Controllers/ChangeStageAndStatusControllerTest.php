<?php

declare(strict_types=1);

use App\Enums\Applications\ClosedReason;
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

it('changes the application submitted date when status is Submitted', function () {
    $application = Application::factory()->targetNone()->create([
        'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
    ]);

    Passport::actingAs($actor);

    patchJson(
        uri: route('api.v2.applications.enablement.change-stage-and-status', [
            'application' => $application->guid,
        ]),
        data: [
            'status' => (string) ApplicationStatus::submitted(),
            'stage' => (string) ApplicationStage::submittedToLender(),
            'submittedDate' => '10-06-2025',
        ]
    )
        ->assertNoContent();

    assertEquals((string) ApplicationStatus::submitted(), $application->refresh()->status);
    assertEquals((string) ApplicationStage::submittedToLender(), $application->stage);
    assertEquals(new CarbonImmutable('10-06-2025'), $application->submitted_to_lender_date);
});

it('changes the application approval date when status is Approved', function () {
    $application = Application::factory()->targetNone()->create([
        'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
    ]);

    Passport::actingAs($actor);

    patchJson(
        uri: route('api.v2.applications.enablement.change-stage-and-status', [
            'application' => $application->guid,
        ]),
        data: [
            'status' => (string) ApplicationStatus::approved(),
            'stage' => (string) ApplicationStage::approvedWithConditions(),
            'approvedDate' => '12-06-2025',
        ]
    )
        ->assertNoContent();

    assertEquals((string) ApplicationStatus::approved(), $application->refresh()->status);
    assertEquals((string) ApplicationStage::approvedWithConditions(), $application->stage);
    assertEquals(new CarbonImmutable('12-06-2025'), $application->approval_date);
});

it('changes the application closed date when status is Closed Won', function () {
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
            'closedDate' => '12-06-2025',
        ]
    )
        ->assertNoContent();

    assertEquals((string) ApplicationStatus::closedWon(), $application->refresh()->status);
    assertEquals((string) ApplicationStage::closedWon(), $application->stage);
    assertEquals(new CarbonImmutable('12-06-2025'), $application->closed_date);
});

it('changes the application closed date when status is Closed Lost', function () {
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
            'closedDate' => '12-06-2025',
        ]
    )
        ->assertNoContent();

    assertEquals((string) ApplicationStatus::closedLost(), $application->refresh()->status);
    assertEquals((string) ApplicationStage::closedLost(), $application->stage);
    assertEquals(new CarbonImmutable('12-06-2025'), $application->closed_date);
});

it('validates closedDate is not in the future', function () {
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
            'closedDate' => '20-06-2025',
        ]
    )
        ->assertJsonFragment([
            'closedDate' => ['The closed date field must be a date before or equal to tomorrow.'],
        ])
        ->assertUnprocessable()
        ->assertValidationFields(
            'closedDate'
        );
});

it('validates submittedDate is not in the future', function () {
    $application = Application::factory()->targetNone()->create([
        'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
    ]);

    Passport::actingAs($actor);

    patchJson(
        uri: route('api.v2.applications.enablement.change-stage-and-status', [
            'application' => $application->guid,
        ]),
        data: [
            'status' => (string) ApplicationStatus::submitted(),
            'stage' => (string) ApplicationStage::submittedToLender(),
            'submittedDate' => '20-06-2025',
        ]
    )
        ->assertJsonFragment([
            'submittedDate' => ['The submitted date field must be a date before or equal to tomorrow.'],
        ])
        ->assertUnprocessable()
        ->assertValidationFields(
            'submittedDate'
        );
});

it('validates approvedDate is not in the future', function () {
    $application = Application::factory()->targetNone()->create([
        'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
    ]);

    Passport::actingAs($actor);

    patchJson(
        uri: route('api.v2.applications.enablement.change-stage-and-status', [
            'application' => $application->guid,
        ]),
        data: [
            'status' => (string) ApplicationStatus::approved(),
            'stage' => (string) ApplicationStage::approvedWithConditions(),
            'approvedDate' => '20-06-2025',
        ]
    )
        ->assertJsonFragment([
            'approvedDate' => ['The approved date field must be a date before or equal to tomorrow.'],
        ])
        ->assertUnprocessable()
        ->assertValidationFields(
            'approvedDate'
        );
});

it('sets submitted_to_lender_date to null when status changes away from Submitted', function () {
    $application = Application::factory()->targetNone()->create([
        'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
        'submitted_to_lender_date' => new CarbonImmutable('15-06-2025'),
    ]);

    Passport::actingAs($actor);

    patchJson(
        uri: route('api.v2.applications.enablement.change-stage-and-status', [
            'application' => $application->guid,
        ]),
        data: [
            'status' => (string) ApplicationStatus::draft(),
            'stage' => (string) ApplicationStage::active(),
        ]
    )
        ->assertNoContent();

    assertEquals((string) ApplicationStatus::draft(), $application->refresh()->status);
    assertEquals((string) ApplicationStage::active(), $application->stage);
    expect($application->submitted_to_lender_date)->toBeNull();
});

it('sets approval_date to null when status changes away from Approved', function () {
    $application = Application::factory()->targetNone()->create([
        'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
        'approval_date' => new CarbonImmutable('15-06-2025'),
    ]);

    Passport::actingAs($actor);

    patchJson(
        uri: route('api.v2.applications.enablement.change-stage-and-status', [
            'application' => $application->guid,
        ]),
        data: [
            'status' => (string) ApplicationStatus::draft(),
            'stage' => (string) ApplicationStage::active(),
        ]
    )
        ->assertNoContent();

    assertEquals((string) ApplicationStatus::draft(), $application->refresh()->status);
    assertEquals((string) ApplicationStage::active(), $application->stage);
    expect($application->approval_date)->toBeNull();
});

it('changes the application closed reason when status is closed lost', function () {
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
            'closedReason' => ClosedReason::NoResponseFromClient->value,
        ]
    )
        ->assertNoContent();

    assertEquals((string) ApplicationStatus::closedLost(), $application->refresh()->status);
    assertEquals((string) ApplicationStage::closedLost(), $application->stage);
    expect($application->closed_reason->value)->toBe(ClosedReason::NoResponseFromClient->value);
});

it('validates closedReason is a valid enum value', function () {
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
            'closedReason' => 'Invalid Reason',
        ]
    )
        ->assertUnprocessable()
        ->assertValidationFields(
            'closedReason'
        );
});

it('sets closed_reason to null when status changes away from Closed Lost', function () {
    $application = Application::factory()->targetNone()->create([
        'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
        'closed_reason' => ClosedReason::NoResponseFromClient,
    ]);

    Passport::actingAs($actor);

    patchJson(
        uri: route('api.v2.applications.enablement.change-stage-and-status', [
            'application' => $application->guid,
        ]),
        data: [
            'status' => (string) ApplicationStatus::draft(),
            'stage' => (string) ApplicationStage::active(),
        ]
    )
        ->assertNoContent();

    assertEquals((string) ApplicationStatus::draft(), $application->refresh()->status);
    assertEquals((string) ApplicationStage::active(), $application->stage);
    expect($application->closed_reason)->toBeNull();
});

it('sets closed_date to null when status changes away from Closed Lost', function () {
    $application = Application::factory()->targetNone()->create([
        'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
        'closed_date' => new CarbonImmutable('15-06-2025'),
    ]);

    Passport::actingAs($actor);

    patchJson(
        uri: route('api.v2.applications.enablement.change-stage-and-status', [
            'application' => $application->guid,
        ]),
        data: [
            'status' => (string) ApplicationStatus::draft(),
            'stage' => (string) ApplicationStage::active(),
        ]
    )
        ->assertNoContent();

    assertEquals((string) ApplicationStatus::draft(), $application->refresh()->status);
    assertEquals((string) ApplicationStage::active(), $application->stage);
    expect($application->closed_date)->toBeNull();
});
