<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Nodifi\Enum\ApplicantType;
use App\Nodifi\Enum\Values\ApplicationType;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

it('returns application type data', function (
    string $factoryMethod,
    callable $type,
    bool $isForBusinessUse,
) {
    $application = Application::factory()->{$factoryMethod}()->create([
        'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
    ]);

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.enablement.application-type', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->assertJson([
            'type' => $type(),
            'isForBusinessUse' => $isForBusinessUse,
        ]);
})->with([
    'Consumer Individual' => [
        'consumerIndividual',
        fn () => (string) ApplicantType::person(),
        false,
    ],
    'Commercial Individual' => [
        'commercialIndividual',
        fn () => (string) ApplicantType::person(),
        true,
    ],
    'Commerical Entity' => [
        'commercialEntity',
        fn () => (string) ApplicantType::business(),
        true,
    ],
]);

it('resolves applicant type when there is no application structure', function () {
    $application = Application::factory()->create([
        'type' => (string) ApplicationType::consumerIndividual(),
        'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
    ]);

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.enablement.application-type', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->assertJson([
            'type' => ApplicantType::person(),
            'isForBusinessUse' => false,
        ]);
});
