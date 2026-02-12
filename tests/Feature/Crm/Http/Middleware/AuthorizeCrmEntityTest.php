<?php

declare(strict_types=1);

use App\Crm\Http\Middleware\AuthorizeCrmEntity;
use App\Models\Application\Group;
use App\Models\Crm\Collection;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\User;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;
use function Pest\Laravel\patchJson;
use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

it('can view entities of type', function (string $entityRouteParameter, string $entityClass, callable $routeAction) {
    $user = $this->resolveActor('user');

    Route::get(sprintf('/test/%ss', $entityRouteParameter), $routeAction)->middleware([
        'auth:api',
        SubstituteBindings::class,
        AuthorizeCrmEntity::class.':'.$entityClass,
    ]);

    getJson(
        uri: sprintf('/test/%ss', $entityRouteParameter),
        headers: $this->authenticateAs($user)
    )->assertNoContent();
})->with([
    'individual' => ['individual', Individual::class, fn (Individual $individual) => response()->noContent()],
    'organisation' => ['organisation', Organisation::class, fn (Organisation $organisation) => response()->noContent()],
    'collection' => ['collection', Collection::class, fn (Collection $collection) => response()->noContent()],
]);

it('can view entities that belong to the same broker group as the authenticated user', function (string $entityRouteParameter, string $entityClass, callable $routeAction) {
    $user = $this->resolveActor('user');

    $entity = $entityClass::factory()
        ->ownedBy($user)
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create();

    Route::get(sprintf('/test/%ss/{%s}', $entityRouteParameter, $entityRouteParameter), $routeAction)->middleware([
        'auth:api',
        SubstituteBindings::class,
        AuthorizeCrmEntity::class.':'.$entityClass,
    ]);

    getJson(
        uri: sprintf('/test/%ss/%s', $entityRouteParameter, $entity->id),
        headers: $this->authenticateAs($user)
    )->assertNoContent();
})->with([
    'individual' => ['individual', Individual::class, fn (Individual $individual) => response()->noContent()],
    'organisation' => ['organisation', Organisation::class, fn (Organisation $organisation) => response()->noContent()],
    'collection' => ['collection', Collection::class, fn (Collection $collection) => response()->noContent()],
]);

it('can always create new entities', function (string $entityRouteParameter, string $entityClass, callable $routeAction) {
    $user = $this->resolveActor('user');

    Route::post(sprintf('/test/%ss', $entityRouteParameter), $routeAction)->middleware([
        'auth:api',
        SubstituteBindings::class,
        AuthorizeCrmEntity::class.':'.$entityClass,
    ]);

    postJson(
        uri: sprintf('/test/%ss', $entityRouteParameter),
        headers: $this->authenticateAs($user)
    )->assertNoContent();
})->with([
    'individual' => ['individual', Individual::class, fn (Individual $individual) => response()->noContent()],
    'organisation' => ['organisation', Organisation::class, fn (Organisation $organisation) => response()->noContent()],
    'collection' => ['collection', Collection::class, fn (Collection $collection) => response()->noContent()],
]);

it('can update entities that belong to the same broker group as the authenticated user', function (string $entityRouteParameter, string $entityClass, callable $routeAction) {
    $user = $this->resolveActor('user');

    $entity = $entityClass::factory()
        ->ownedBy($user)
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create();

    Route::patch(sprintf('/test/%ss/{%s}', $entityRouteParameter, $entityRouteParameter), $routeAction)->middleware([
        'auth:api',
        SubstituteBindings::class,
        AuthorizeCrmEntity::class.':'.$entityClass,
    ]);

    patchJson(
        uri: sprintf('/test/%ss/%s', $entityRouteParameter, $entity->id),
        headers: $this->authenticateAs($user)
    )->assertNoContent();
})->with([
    'individual' => ['individual', Individual::class, fn (Individual $individual) => response()->noContent()],
    'organisation' => ['organisation', Organisation::class, fn (Organisation $organisation) => response()->noContent()],
    'collection' => ['collection', Collection::class, fn (Collection $collection) => response()->noContent()],
]);

it('rejects viewing entities from other broker groups', function (string $entityRouteParameter, string $entityClass, callable $routeAction) {
    $user = $this->resolveActor('user');
    $otherBrokerGroup = Group::factory()->create();
    $otherUser = User::factory()
        ->for($otherBrokerGroup, 'defaultGroup')
        ->hasAttached($otherBrokerGroup)
        ->create();

    $entity = $entityClass::factory()
        ->ownedBy($otherUser)
        ->ownedByBrokerGroup($otherBrokerGroup)
        ->create();

    Route::get(sprintf('/test/%ss/{%s}', $entityRouteParameter, $entityRouteParameter), $routeAction)->middleware([
        'auth:api',
        SubstituteBindings::class,
        AuthorizeCrmEntity::class.':'.$entityClass,
    ]);

    getJson(
        uri: sprintf('/test/%ss/%s', $entityRouteParameter, $entity->id),
        headers: $this->authenticateAs($user)
    )->assertForbidden();
})->with([
    'individual' => ['individual', Individual::class, fn (Individual $individual) => response()->noContent()],
    'organisation' => ['organisation', Organisation::class, fn (Organisation $organisation) => response()->noContent()],
    'collection' => ['collection', Collection::class, fn (Collection $collection) => response()->noContent()],
]);

it('rejects updating entities from other broker groups', function (string $entityRouteParameter, string $entityClass, callable $routeAction) {
    $user = $this->resolveActor('user');
    $otherBrokerGroup = Group::factory()->create();
    $otherUser = User::factory()
        ->for($otherBrokerGroup, 'defaultGroup')
        ->hasAttached($otherBrokerGroup)
        ->create();

    $entity = $entityClass::factory()
        ->ownedBy($otherUser)
        ->ownedByBrokerGroup($otherBrokerGroup)
        ->create();

    Route::patch(sprintf('/test/%ss/{%s}', $entityRouteParameter, $entityRouteParameter), $routeAction)->middleware([
        'auth:api',
        SubstituteBindings::class,
        AuthorizeCrmEntity::class.':'.$entityClass,
    ]);

    patchJson(
        uri: sprintf('/test/%ss/%s', $entityRouteParameter, $entity->id),
        headers: $this->authenticateAs($user)
    )->assertForbidden();
})->with([
    'individual' => ['individual', Individual::class, fn (Individual $individual) => response()->noContent()],
    'organisation' => ['organisation', Organisation::class, fn (Organisation $organisation) => response()->noContent()],
    'collection' => ['collection', Collection::class, fn (Collection $collection) => response()->noContent()],
]);
