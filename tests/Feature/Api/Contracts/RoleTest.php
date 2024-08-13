<?php

namespace Tests\Feature\Api\Contracts;

use App\Role;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MakesJsonApiRequests::class,
)->group('Contract');

/**
 * Tests for Create, Update and Delete is not implemented.
 * Testing Listing, Showing only.
 */
beforeEach(function () {
    Passport::actingAs($this->resolveActor('admin'));
});

it('can list role resource', function (): void {
    Role::factory()->times(20)->create();

    $this
        ->withResourceType('roles')
        ->doSearch()
        ->assertOk()
        ->assertJsonSchema('schemas/role.index.json');
});

it('can show role resource', function (): void {
    /** @var \App\Models\Application\Role */
    $role = Role::factory()->create();

    $this
        ->withResourceType('roles')
        ->doRead($role->getKey())
        ->assertOk()
        ->assertFetchedOne($role)
        ->assertJsonSchema('schemas/role.show.json');
});

it('sets valid active enum values', function (int $active): void {
    /** @var \App\Models\Application\Role */
    $role = Role::factory()->create([
        'active' => $active,
    ]);

    $this
        ->withResourceType('roles')
        ->doRead($role->getKey())
        ->assertOk()
        ->assertFetchedOne($role)
        ->assertJsonSchema('schemas/role.show.json');
})->with('activeDataProvider');

dataset('activeDataProvider', function () {
    yield 'Active' => [1];

    yield 'Inactive' => [0];
});
