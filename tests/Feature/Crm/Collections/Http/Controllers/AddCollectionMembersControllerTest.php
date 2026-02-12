<?php

declare(strict_types=1);

use App\Models\Application\Group;
use App\Models\Crm as Models;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $this->broker = $this->resolveActor('user');

    $this->broker->groups()->attach($brokerGroup);
    $this->broker->defaultGroup()->associate($brokerGroup);

    actingAs($this->broker);
});

it('cannot add an individual not owned by the broker group', function () {
    $collection = Models\Collection::factory()
        ->ownedBy($this->broker)
        ->ownedByBrokerGroup($this->broker->defaultGroupOrFail())
        ->create([
            'name' => 'Some Group',
        ]);

    $otherIndividual = Models\Individual::factory()
        ->ownedByBrokerGroup()
        ->create();

    postJson(
        uri: route('api.v2.groups.members.store', [
            'collection' => $collection->id,
        ]),
        data: [
            'individualIds' => [
                $otherIndividual->id,
            ],
        ]
    )
        ->assertUnprocessable()
        ->assertJsonValidationErrors('individualIds.0');
});

it('can add an individual to a collection', function () {
    $collection = Models\Collection::factory()
        ->ownedBy($this->broker)
        ->ownedByBrokerGroup($this->broker->defaultGroupOrFail())
        ->create([
            'name' => 'Some Group',
        ]);

    $newIndividual = Models\Individual::factory()
        ->ownedByBrokerGroup($this->broker->defaultGroupOrFail())
        ->create();

    postJson(
        uri: route('api.v2.groups.members.store', [
            'collection' => $collection->id,
        ]),
        data: [
            'individualIds' => [
                $newIndividual->id,
            ],
        ]
    )->assertNoContent();

    expect($collection->refresh()->individualMembers)
        ->toHaveCount(1)
        ->first()->id->toBe($newIndividual->id);
});

it('does not add an individual multiple times', function () {
    $individual = Models\Individual::factory()
        ->ownedByBrokerGroup($this->broker->defaultGroupOrFail())
        ->create([
            'first_name' => 'Some',
            'middle_name' => null,
            'preferred_name' => null,
            'last_name' => 'Individual',
        ]);

    $collection = Models\Collection::factory()
        ->ownedBy($this->broker)
        ->ownedByBrokerGroup($this->broker->defaultGroupOrFail())
        ->hasIndividual($individual)
        ->create([
            'name' => 'Some Group',
        ]);

    postJson(
        uri: route('api.v2.groups.members.store', [
            'collection' => $collection->id,
        ]),
        data: [
            'individualIds' => [
                $individual->id,
            ],
        ]
    )->assertNoContent();

    expect($collection->refresh()->individualMembers)
        ->toHaveCount(1)
        ->first()->id->toBe($individual->id);
});

it('accepts an empty array and makes no changes', function () {
    $collection = Models\Collection::factory()
        ->ownedBy($this->broker)
        ->ownedByBrokerGroup($this->broker->defaultGroupOrFail())
        ->hasIndividual(Models\Individual::factory()
            ->ownedByBrokerGroup($this->broker->defaultGroupOrFail())
            ->create([
                'first_name' => 'Some',
                'middle_name' => null,
                'preferred_name' => null,
                'last_name' => 'Individual',
            ])
        )
        ->create();

    postJson(
        uri: route('api.v2.groups.members.store', [
            'collection' => $collection->id,
        ]),
        data: [
            'individualIds' => [],
        ]
    )->assertNoContent();

    expect($collection->refresh()->individualMembers)->toHaveCount(1);
});

it('does not create duplicate member associations when requests contains duplicate ids', function () {
    $individual = Models\Individual::factory()
        ->ownedByBrokerGroup($this->broker->defaultGroupOrFail())
        ->create([
            'first_name' => 'Some',
            'middle_name' => null,
            'preferred_name' => null,
            'last_name' => 'Individual',
        ]);

    $collection = Models\Collection::factory()
        ->ownedBy($this->broker)
        ->ownedByBrokerGroup($this->broker->defaultGroupOrFail())
        ->create();

    postJson(
        uri: route('api.v2.groups.members.store', [
            'collection' => $collection->id,
        ]),
        data: [
            'individualIds' => [
                $individual->id,
                $individual->id,
            ],
        ]
    )->assertNoContent();

    expect($collection->refresh()->individualMembers)->toHaveCount(1);
});

it('adds multiple individuals in one request', function () {
    $collection = Models\Collection::factory()
        ->ownedBy($this->broker)
        ->ownedByBrokerGroup($this->broker->defaultGroupOrFail())
        ->create();

    [$a, $b, $c] = Models\Individual::factory()
        ->count(3)
        ->ownedByBrokerGroup($this->broker->defaultGroupOrFail())
        ->create();

    postJson(
        uri: route('api.v2.groups.members.store', [
            'collection' => $collection->id,
        ]),
        data: [
            'individualIds' => [
                $a->id,
                $b->id,
                $c->id,
            ],
        ]
    )->assertNoContent();

    expect($collection->refresh()->individualMembers->pluck('id')->all())
        ->toBe([$a->id, $b->id, $c->id]);
});
