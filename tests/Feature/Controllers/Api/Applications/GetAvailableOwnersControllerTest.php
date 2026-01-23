<?php

declare(strict_types=1);

use App\Models\Application\Application;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

it('authenticates the endpoint', function () {
    getJson(route('api.v2.applications.available-owners', Application::factory()->create()))
        ->assertUnauthorized();
});

it('returns accessible users for who can own existing application', function (string $user, int $expectedCount) {
    $actor = $this->resolveActor($user);

    $application = Application::factory()
        ->for($actor->defaultGroup)
        ->for($actor, 'owner')
        ->create();

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.available-owners', $application))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json('data'))
            ->toHaveCount($expectedCount)
        );
})->with([
    'user can access only themselves' => [
        'user',
        1,
    ],
    'group manager can access users in the application group' => [
        'group_app_manager',
        8,
    ],
    'admin can access all uses in the application group' => [
        'admin',
        8,
    ],
]);

it('can filter available owner users by name', function (string $user, int $expectedCount) {
    $actor = $this->resolveActor($user);

    $application = Application::factory()
        ->for($actor->defaultGroup)
        ->for($actor, 'owner')
        ->create();

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.available-owners', [
        $application,
        'filter' => 'testing.user',
    ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json('data'))
            ->toHaveCount($expectedCount)
        );
})->with([
    'user can access only themselves' => [
        'user',
        1,
    ],
    'group manager can access users in the application group' => [
        'group_app_manager',
        2,
    ],
    'admin can access all uses in the application group' => [
        'admin',
        2,
    ],
]);
