<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\patchJson;
use function PHPUnit\Framework\assertEquals;

uses(TenantedTestCase::class);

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

it('fails if application is closed', function () {
    $application = Application::factory()->targetNone()->create([
        'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
    ]);

    $application->update([
        'state' => (string) ApplicationStage::closedLost(),
        'status' => (string) ApplicationStatus::closedLost(),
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
        ->assertForbidden();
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
