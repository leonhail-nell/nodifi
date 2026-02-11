<?php

declare(strict_types=1);

use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\User;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    $this->brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $this->broker = $this->resolveActor('group_app_manager');

    $this->broker->groups()->attach($this->brokerGroup);
    $this->broker->defaultGroup()->associate($this->brokerGroup);
    $this->broker->save();

    $this->newOwner = User::factory()->create();
    $this->newOwner->groups()->attach($this->brokerGroup);
    $this->newOwner->defaultGroup()->associate($this->brokerGroup);
    $this->newOwner->save();

    $this->individual = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create([
            'first_name' => 'John',
            'last_name' => 'Smith',
        ]);

    actingAs($this->broker);
});

it('can change the owner of an individual', function () {
    expect($this->individual->owner)->toBeNull();

    postJson(
        uri: route('api.v2.individuals.change-owner', [
            'individual' => $this->individual->id,
        ]),
        data: [
            'ownerId' => $this->newOwner->id,
        ],
    )->assertNoContent();

    expect($this->individual->refresh())
        ->owning_user_id->toBe($this->newOwner->id)
        ->owner->id->toBe($this->newOwner->id);
});

it('returns validation error when ownerId is missing', function () {
    postJson(
        uri: route('api.v2.individuals.change-owner', [
            'individual' => $this->individual->id,
        ]),
        data: [],
    )->assertUnprocessable()
        ->assertJsonValidationErrors(['ownerId']);
});

it('returns validation error when ownerId does not exist', function () {
    postJson(
        uri: route('api.v2.individuals.change-owner', [
            'individual' => $this->individual->id,
        ]),
        data: [
            'ownerId' => '999999999',
        ],
    )->assertUnprocessable()
        ->assertJsonValidationErrors(['ownerId']);
});

it('returns validation error when user is not accessible', function () {
    // Use a regular user actor (not admin) for this test as admin can access all users
    $regularBroker = $this->resolveActor('user');
    $regularBroker->groups()->attach($this->brokerGroup);
    $regularBroker->defaultGroup()->associate($this->brokerGroup);
    $regularBroker->save();

    $inaccessibleUser = User::factory()->create();

    actingAs($regularBroker);

    postJson(
        uri: route('api.v2.individuals.change-owner', [
            'individual' => $this->individual->id,
        ]),
        data: [
            'ownerId' => $inaccessibleUser->id,
        ],
    )->assertUnprocessable()
        ->assertJsonValidationErrors(['ownerId']);
});
