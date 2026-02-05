<?php

declare(strict_types=1);

use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\Values\AustralianPhoneNumber;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

it('can locate duplicate individuals by first name and last name combination', function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $broker = $this->resolveActor('user');

    $broker->groups()->attach($brokerGroup);
    $broker->defaultGroup()->associate($brokerGroup);

    Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'first_name' => 'John',
            'middle_name' => null,
            'preferred_name' => null,
            'last_name' => 'Smith',
        ]);

    Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'first_name' => 'John',
            'last_name' => 'Doe',
        ]);

    Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'first_name' => 'John',
            'middle_name' => 'King',
            'last_name' => 'Smith',
            'preferred_name' => 'Jonny',
        ]);

    actingAs($broker);

    getJson(
        uri: route('api.v2.individuals.duplicates', [
            'firstName' => 'John',
            'lastName' => 'Smith',
        ]),
    )
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has(2)
            ->has(0, fn (AssertableJson $json) => $json
                ->has('id')
                ->where('name', 'John Smith')
                ->has('email')
                ->has('phone')
                ->has('roles')
                ->has('createdAt')
                ->has('updatedAt')
                ->has('isArchived')
            )
            ->has(1, fn (AssertableJson $json) => $json
                ->has('id')
                ->where('name', 'John (Jonny) King Smith')
                ->has('email')
                ->has('phone')
                ->has('roles')
                ->has('createdAt')
                ->has('updatedAt')
                ->has('isArchived')
            )
        );
});

it('can locate duplicate individuals by phone number', function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $broker = $this->resolveActor('user');

    $broker->groups()->attach($brokerGroup);
    $broker->defaultGroup()->associate($brokerGroup);

    Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'phone' => AustralianPhoneNumber::make('0445 786 315'),
        ]);

    Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'phone' => AustralianPhoneNumber::make('1300 123 456'),
        ]);

    Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'phone' => AustralianPhoneNumber::make('+614 4578 6315'),
        ]);

    actingAs($broker);

    getJson(
        uri: route('api.v2.individuals.duplicates', [
            'firstName' => 'Does Not',
            'lastName' => 'Matter',
            'phone' => '0445786315',
        ]),
    )
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has(2)
            ->has(0, fn (AssertableJson $json) => $json
                ->has('id')
                ->has('name')
                ->has('email')
                ->where('phone', '0445 786 315')
                ->has('roles')
                ->has('createdAt')
                ->has('updatedAt')
                ->has('isArchived')
            )
            ->has(1, fn (AssertableJson $json) => $json
                ->has('id')
                ->has('name')
                ->has('email')
                ->where('phone', '0445 786 315')
                ->has('roles')
                ->has('createdAt')
                ->has('updatedAt')
                ->has('isArchived')
            )
        );
});

it('can locate duplicate individuals by email', function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $broker = $this->resolveActor('user');

    $broker->groups()->attach($brokerGroup);
    $broker->defaultGroup()->associate($brokerGroup);

    Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'email' => 'individual1@example.test',
        ]);

    Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'email' => 'individual2@example.test',
        ]);

    Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'email' => 'individual1@example.test',
        ]);

    actingAs($broker);

    getJson(
        uri: route('api.v2.individuals.duplicates', [
            'firstName' => 'Does Not',
            'lastName' => 'Matter',
            'email' => 'individual1@example.test',
        ]),
    )
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has(2)
            ->has(0, fn (AssertableJson $json) => $json
                ->has('id')
                ->has('name')
                ->where('email', 'individual1@example.test')
                ->has('phone')
                ->has('roles')
                ->has('createdAt')
                ->has('updatedAt')
                ->has('isArchived')
            )
            ->has(1, fn (AssertableJson $json) => $json
                ->has('id')
                ->has('name')
                ->where('email', 'individual1@example.test')
                ->has('phone')
                ->has('roles')
                ->has('createdAt')
                ->has('updatedAt')
                ->has('isArchived')
            )
        );
});

it('can locate duplicate individuals by multiple aspects', function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $broker = $this->resolveActor('user');

    $broker->groups()->attach($brokerGroup);
    $broker->defaultGroup()->associate($brokerGroup);

    Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'first_name' => 'John',
            'middle_name' => null,
            'preferred_name' => null,
            'last_name' => 'Smith',
            'phone' => AustralianPhoneNumber::make('0445 786 315'),
        ]);

    Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'first_name' => 'John',
            'middle_name' => null,
            'preferred_name' => null,
            'last_name' => 'Smith',
            'phone' => AustralianPhoneNumber::make('1300 123 456'),
        ]);

    Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'first_name' => 'Someone',
            'middle_name' => null,
            'preferred_name' => null,
            'last_name' => 'Else',
            'phone' => AustralianPhoneNumber::make('+614 4578 6315'),
        ]);

    actingAs($broker);

    getJson(
        uri: route('api.v2.individuals.duplicates', [
            'firstName' => 'John',
            'lastName' => 'Smith',
            'phone' => '0445786315',
        ]),
    )
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has(3)
            ->has(0, fn (AssertableJson $json) => $json
                ->has('id')
                ->where('name', 'John Smith')
                ->has('email')
                ->where('phone', '0445 786 315')
                ->has('roles')
                ->has('createdAt')
                ->has('updatedAt')
                ->has('isArchived')
            )
            ->has(1, fn (AssertableJson $json) => $json
                ->has('id')
                ->where('name', 'John Smith')
                ->has('email')
                ->where('phone', '1300 123 456')
                ->has('roles')
                ->has('createdAt')
                ->has('updatedAt')
                ->has('isArchived')
            )
            ->has(2, fn (AssertableJson $json) => $json
                ->has('id')
                ->where('name', 'Someone Else')
                ->has('email')
                ->where('phone', '0445 786 315')
                ->has('roles')
                ->has('createdAt')
                ->has('updatedAt')
                ->has('isArchived')
            )
        );
});

it('excludes archived individuals totaly from duplicate results', function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $broker = $this->resolveActor('user');

    $broker->groups()->attach($brokerGroup);
    $broker->defaultGroup()->associate($brokerGroup);

    // Archived individual - should be ignored
    Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->archived()
        ->create([
            'first_name' => 'John',
            'middle_name' => null,
            'preferred_name' => null,
            'last_name' => 'Smith',
        ]);

    // Active individual - should be found
    Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'first_name' => 'John',
            'middle_name' => null,
            'preferred_name' => null,
            'last_name' => 'Smith',
        ]);

    actingAs($broker);

    getJson(
        uri: route('api.v2.individuals.duplicates', [
            'firstName' => 'John',
            'lastName' => 'Smith',
        ]),
    )
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has(1) // Only the active one should be found
            ->has(0, fn (AssertableJson $json) => $json
                ->where('name', 'John Smith')
                ->where('isArchived', false)
                ->etc()
            )
        );
});
