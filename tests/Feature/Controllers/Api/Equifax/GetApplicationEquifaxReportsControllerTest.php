<?php

declare(strict_types=1);

use App\Equifax\Data\EquifaxReportRowData;
use App\Models\Application\Application;
use App\Models\Application\EquifaxReport;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax');

beforeEach(function () {
    $this->application = Application::factory()
        ->commercialEntity()
        ->create();

    $this->application
        ->getPrimaryPerson()
        ->equifaxReports()
        ->save(EquifaxReport::factory()->make());

    $this->application
        ->primaryBusiness()
        ->equifaxReports()
        ->save(EquifaxReport::factory()->make());

    $this->application
        ->primaryPurchase()
        ->equifaxReports()
        ->save(EquifaxReport::factory()->make());

    EquifaxReport::factory()
        ->for($this->application)
        ->createMany(20);
});

it('prevents access if user has not enabled equifax', function () {
    Passport::actingAs($this->resolveActor('user'));

    $this->getJson(route('api.v2.equifax-reports.reports.index', [
        'application' => $this->application->guid,
    ]))
        ->assertForbidden();
});

it('prevents access if user does not have access to the application', function () {
    Passport::actingAs($user = $this->resolveActor('user'));

    $user->defaultGroup->settings->canUseEquifax = true;
    $user->defaultGroup->save();

    $this->getJson(route('api.v2.equifax-reports.reports.index', [
        'application' => $this->application->guid,
    ]))
        ->assertForbidden();
});

it('returns the associated reports scoped to the application', function () {
    Passport::actingAs($user = $this->resolveActor('user'));

    $user->defaultGroup->settings->canUseEquifax = true;
    $user->defaultGroup->save();

    $this->application->forceFill([
        'owner_user_id' => $user->id,
    ])->save();

    $this->getJson(route('api.v2.equifax-reports.reports.index', [
        'application' => $this->application->guid,
    ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response)
            ->toHaveDataStructureInCollection(EquifaxReportRowData::class)
            ->and($response->json())
            ->toHaveCount(20)
        );
});

it('filters equifax reports down to specific entities', function (string $entity, string $id) {
    Passport::actingAs($user = $this->resolveActor('user'));

    $user->defaultGroup->settings->canUseEquifax = true;
    $user->defaultGroup->save();

    $this->application->forceFill([
        'owner_user_id' => $user->id,
    ])->save();

    $this->getJson(route('api.v2.equifax-reports.reports.index', [
        'application' => $this->application->guid,
        $entity => $id,
    ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response)
            ->toHaveDataStructureInCollection(EquifaxReportRowData::class)
            ->and($response->json())
            ->toHaveCount(1)
        );
})->with([
    'person' => [
        'personId',
        fn () => $this->application->getPrimaryPerson()->id,
    ],
    'business' => [
        'businessId',
        fn () => $this->application->primaryBusiness()->id,
    ],
    'purchase' => [
        'purchaseId',
        fn () => $this->application->primaryPurchase()->id,
    ],
]);
