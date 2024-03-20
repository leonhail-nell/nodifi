<?php

declare(strict_types=1);

use App\Data\FeatureStatusData;
use Illuminate\Testing\TestResponse;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('Equifax');

it('authenticates the endpoint', function () {
    getJson(route('api.v2.equifax-reports.check'))->assertUnauthorized();
});

it('does not authorise status check without default group set', function () {
    $actor = $this->resolveActor('user');
    $actor->defaultGroup()->dissociate()->save();

    getJson(
        uri: route('api.v2.equifax-reports.check'),
        headers: $this->authenticateAs($actor),
    )->assertForbidden();
});

it('determines the status of equifax reporting', function (bool $status) {
    $actor = $this->resolveActor('user');
    $actor->defaultGroup->settings->canUseEquifax = $status;
    $actor->defaultGroup->save();

    getJson(
        uri: route('api.v2.equifax-reports.check'),
        headers: $this->authenticateAs($actor)
    )
        ->assertOk()
        ->tap(function (TestResponse $response) use ($status) {
            expect($response)
                ->toHaveDataStructure(FeatureStatusData::class)
                ->and($response->json())
                ->enabled->toBe($status);
        });
})->with([
    'Equifax enabled' => [true],
    'Equifax disabled' => [false],
]);
