<?php

namespace Tests\Feature\Api\Contracts;

use App\User;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MakesJsonApiRequests::class,
)->group('Contract');

beforeEach(function () {
    Passport::actingAs($this->resolveActor('admin'));
});

it('returns the paginated list of users', function (): void {
    $this
        ->withResourceType('users')
        ->doSearch()
        ->assertOk()
        ->assertJsonSchema('schemas/user.index.json');
});

it('checks the schema format of a single user', function (): void {
    /** @var \App\User $user */
    $user = User::factory()->create();

    $this
        ->withResourceType('users')
        ->doRead($user->getKey())
        ->assertOk()
        ->assertFetchedOne($user)
        ->assertJsonSchema('schemas/user.show.json');
});

it('sets valid active enum values', function (?int $active): void {
    /** @var \App\User $user */
    $user = User::factory()->create([
        'active' => $active,
    ]);

    $this
        ->withResourceType('users')
        ->doRead($user->getKey())
        ->assertOk()
        ->assertFetchedOne($user)
        ->assertJsonSchema('schemas/user.show.json');
})->with('activeDataProvider');

dataset('activeDataProvider', function () {
    yield 'Active' => [1];

    yield 'Inactive' => [0];

    yield 'Null' => [null];
});
