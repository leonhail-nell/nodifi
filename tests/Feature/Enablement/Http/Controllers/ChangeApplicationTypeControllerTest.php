<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Nodifi\Enum\ApplicantType;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\ApplicationType;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\patchJson;
use function PHPUnit\Framework\assertEquals;

uses(TenantedTestCase::class);

it('changes the application type', function () {
    $application = Application::factory()->consumerIndividual()->create([
        'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
    ]);

    Passport::actingAs($actor);

    patchJson(
        uri: route('api.v2.applications.enablement.change-application-type', [
            'application' => $application->guid,
        ]),
        data: [
            'type' => (string) ApplicantType::person(),
            'isForBusinessUse' => true,
        ],
    )->assertNoContent();

    assertEquals(ApplicationType::commercialPAYGChattelMortgage(), $application->refresh()->type);
});

it('only requires the business use parameter when needed', function () {
    $application = Application::factory()->consumerIndividual()->create([
        'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
    ]);

    Passport::actingAs($actor);

    patchJson(
        uri: route('api.v2.applications.enablement.change-application-type', [
            'application' => $application->guid,
        ]),
        data: [
            'type' => (string) ApplicantType::business(),
        ],
    )->assertNoContent();

    assertEquals(ApplicationType::commercialCompany(), $application->refresh()->type);
});

it('requires a valid applicant type', function () {
    $application = Application::factory()->consumerIndividual()->create([
        'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
    ]);

    Passport::actingAs($actor);

    patchJson(
        uri: route('api.v2.applications.enablement.change-application-type', [
            'application' => $application->guid,
        ]),
        data: [
            'type' => 'Beep Boop',
        ],
    )
        ->assertBadRequest()
        ->assertValidationFields('type');
});

it('requires for business use for individual applications', function () {
    $application = Application::factory()->consumerIndividual()->create([
        'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
    ]);

    Passport::actingAs($actor);

    patchJson(
        uri: route('api.v2.applications.enablement.change-application-type', [
            'application' => $application->guid,
        ]),
        data: [
            'type' => (string) ApplicantType::person(),
        ],
    )
        ->assertBadRequest()
        ->assertValidationFields('isForBusinessUse');
});

it('forbids changing application type when application is closed', function () {
    $application = Application::factory()->consumerIndividual()->create([
        'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
    ]);

    $application->update([
        'status' => ApplicationStatus::closedWon(),
    ]);

    Passport::actingAs($actor);

    patchJson(
        uri: route('api.v2.applications.enablement.change-application-type', [
            'application' => $application->guid,
        ]),
        data: [
            'type' => (string) ApplicantType::person(),
            'isForBusinessUse' => true,
        ],
    )
        ->assertForbidden();
});
