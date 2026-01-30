<?php

declare(strict_types=1);

use App\Crm\Enums\EntityType;
use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;

uses(TenantedTestCase::class);

beforeEach(function () {
    $this->brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $this->broker = $this->resolveActor('user');

    $this->broker->groups()->attach($this->brokerGroup);
    $this->broker->defaultGroup()->associate($this->brokerGroup);
    $this->broker->save();

    $this->individual = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();
});

it('returns applicable relationships', function () {
    $otherIndividual = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    actingAs($this->broker)
        ->getJson(
            uri: route('api.v2.individuals.relationships.applicable-relationships', [
                'individual' => $this->individual->id,
            ]),
        )
        ->assertOk()
        ->assertJsonCount(2, 'data');
});

it('excludes the current individual from results', function () {
    actingAs($this->broker)
        ->getJson(
            uri: route('api.v2.individuals.relationships.applicable-relationships', [
                'individual' => $this->individual->id,
            ]),
        )
        ->assertOk()
        ->assertJsonMissing(['id' => $this->individual->id]);
});

it('filters by entity type', function () {
    Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    actingAs($this->broker)
        ->getJson(
            uri: route('api.v2.individuals.relationships.applicable-relationships', [
                'individual' => $this->individual->id,
                'entityType' => EntityType::Individual->value,
            ]),
        )
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.entityType', EntityType::Individual->value);
});

it('filters by search term', function () {
    Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create(['first_name' => 'John', 'last_name' => 'Smith']);

    Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create(['first_name' => 'Jane', 'last_name' => 'Doe']);

    actingAs($this->broker)
        ->getJson(
            uri: route('api.v2.individuals.relationships.applicable-relationships', [
                'individual' => $this->individual->id,
                'filter' => 'John',
            ]),
        )
        ->assertOk()
        ->assertJsonCount(1, 'data');
});

it('excludes archived individuals', function () {
    Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->archived()
        ->create();

    actingAs($this->broker)
        ->getJson(
            uri: route('api.v2.individuals.relationships.applicable-relationships', [
                'individual' => $this->individual->id,
            ]),
        )
        ->assertOk()
        ->assertJsonCount(0, 'data');
});

it('excludes archived organisations', function () {
    Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->archived()
        ->create();

    actingAs($this->broker)
        ->getJson(
            uri: route('api.v2.individuals.relationships.applicable-relationships', [
                'individual' => $this->individual->id,
            ]),
        )
        ->assertOk()
        ->assertJsonCount(0, 'data');
});
