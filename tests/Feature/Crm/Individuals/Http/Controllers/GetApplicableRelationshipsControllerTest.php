<?php

declare(strict_types=1);

use App\Crm\Enums\EntityType;
use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds;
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
        ->create([
            'first_name' => 'John',
            'middle_name' => null,
            'last_name' => 'Smith',
        ]);

    Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create([
            'first_name' => 'Jane',
            'middle_name' => null,
            'last_name' => 'Doe',
        ]);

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

it('returns businessKind for organisations', function () {
    Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->company()
        ->create([
            'legal_name' => 'Company Organisation',
        ]);

    Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->partnership()
        ->create([
            'legal_name' => 'Partnership Organisation',
        ]);

    Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->trust()
        ->create([
            'legal_name' => 'Trust Organisation',
        ]);

    actingAs($this->broker)
        ->getJson(
            uri: route('api.v2.individuals.relationships.applicable-relationships', [
                'individual' => $this->individual->id,
                'entityType' => EntityType::Organisation->value,
            ]),
        )
        ->assertOk()
        ->tap(function ($response) {
            expect($response->json('data'))
                ->{0}->businessKind->toEqual(Kinds\Business::company()->value)
                ->{1}->businessKind->toEqual(Kinds\Business::partnership()->value)
                ->{2}->businessKind->toEqual(Kinds\Business::trust()->value);
        });
});

it('returns null businessKind for individuals', function () {
    Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create([
            'first_name' => 'John',
            'middle_name' => null,
            'last_name' => 'Doe',
        ]);

    actingAs($this->broker)
        ->getJson(
            uri: route('api.v2.individuals.relationships.applicable-relationships', [
                'individual' => $this->individual->id,
                'entityType' => EntityType::Individual->value,
            ]),
        )
        ->assertOk()
        ->tap(function ($response) {
            expect($response->json('data'))
                ->{0}->businessKind->toBeNull();
        });
});
