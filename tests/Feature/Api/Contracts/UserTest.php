<?php

namespace Tests\Feature\Api\Contracts;

use App\Enums\AuState;
use App\Nodifi\Enum\Values\State;
use App\User;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Illuminate\Http\Response;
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

it('allows valid state values', function () {
    /** @var \App\User $user */
    $user = User::factory()->create([
        'active' => true,
    ]);

    $this
        ->withResourceType('users')
        ->doUpdate([
            'type' => 'users',
            'id' => $user->getKey(),
            'attributes' => [
                'state' => AuState::VIC->value,
            ],
        ])
        ->assertOk();

    expect($user->refresh()->state)->toBe(AuState::VIC->value);
});

it('disallows invalid state values', function () {
    /** @var \App\User $user */
    $user = User::factory()->create([
        'active' => true,
        'state' => AuState::VIC->value,
    ]);

    $this
        ->withResourceType('users')
        ->doUpdate([
            'type' => 'users',
            'id' => $user->getKey(),
            'attributes' => [
                'state' => State::victoria()->value,
            ],
        ])
        ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY);

    expect($user->refresh()->state)->toBe(AuState::VIC->value);
});

dataset('activeDataProvider', function () {
    yield 'Active' => [1];

    yield 'Inactive' => [0];

    yield 'Null' => [null];
});
