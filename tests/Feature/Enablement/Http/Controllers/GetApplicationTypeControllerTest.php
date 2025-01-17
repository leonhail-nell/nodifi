<?php

declare(strict_types=1);

use App\Enums\Applications\ApplicationFormType;
use App\Models\Application\Application;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Enum\Values\LoanType;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

it('returns application type data', function (
    string $factoryMethod,
    callable $applicationFormType,
    callable $loanType,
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
            'applicationFormType' => $applicationFormType(),
            'loanType' => $loanType(),
            'isForBusinessUse' => $isForBusinessUse,
        ]);
})->with([
    'Consumer Individual' => [
        'consumerIndividual',
        fn () => ApplicationFormType::Individual->value,
        fn () => LoanType::assetFinance(),
        false,
    ],
    'Commercial Individual' => [
        'commercialIndividual',
        fn () => ApplicationFormType::Individual->value,
        fn () => LoanType::assetFinance(),
        true,
    ],
    'Commerical Entity' => [
        'commercialEntity',
        fn () => ApplicationFormType::Business->value,
        fn () => LoanType::assetFinance(),
        true,
    ],
]);

it('resolves applicant type when there is no application structure', function () {
    $application = Application::factory()->create([
        'type' => ApplicationType::consumerIndividual(),
        'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
    ]);

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.enablement.application-type', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->assertJson([
            'applicationFormType' => ApplicationFormType::Individual->value,
            'loanType' => null,
            'isForBusinessUse' => false,
        ]);
});
