<?php

declare(strict_types=1);

use App\Crm\Jobs\CreateBoxFolderForCrmEntity;
use App\Models\Application\Group;
use App\Models\Crm\Individual;
use Illuminate\Testing\Fluent\AssertableJson;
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

it('requires first and last name', function () {
    postJson(
        uri: route('api.v2.individuals.store'),
    )
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['firstName', 'lastName']);
});

it('can create an individual', function () {
    postJson(
        uri: route('api.v2.individuals.store'),
        data: [
            'firstName' => 'John',
            'middleName' => 'King',
            'preferredName' => 'Johnny',
            'lastName' => 'Smith',
            'phone' => '0445786315',
            'email' => 'individual@example.test',
        ]
    )
        ->assertCreated()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has('id')
            ->etc()
        );
});

it('will not allow creating if duplicates exist and have not been acknowledged', function () {
    Individual::factory()
        ->ownedByBrokerGroup($this->broker->defaultGroup)
        ->create([
            'first_name' => 'John',
            'last_name' => 'Smith',
        ]);

    postJson(
        uri: route('api.v2.individuals.store'),
        data: [
            'firstName' => 'John',
            'lastName' => 'Smith',
        ]
    )
        ->assertUnprocessable()
        ->assertJsonValidationErrors('duplicatesChecked');
});

it('will not allow creating if duplicates exist and have not been explicitly acknowledged', function () {
    Individual::factory()
        ->ownedByBrokerGroup($this->broker->defaultGroup)
        ->create([
            'first_name' => 'John',
            'last_name' => 'Smith',
        ]);

    postJson(
        uri: route('api.v2.individuals.store'),
        data: [
            'firstName' => 'John',
            'lastName' => 'Smith',
            'duplicatesChecked' => false,
        ]
    )
        ->assertUnprocessable()
        ->assertJsonValidationErrors('duplicatesChecked');
});

it('allows creation of duplicate individuals of the duplicates are acknowledged', function () {
    Individual::factory()
        ->ownedByBrokerGroup($this->broker->defaultGroup)
        ->create([
            'first_name' => 'John',
            'last_name' => 'Smith',
            'email' => 'individual1@example.test',
        ]);

    postJson(
        uri: route('api.v2.individuals.store'),
        data: [
            'firstName' => 'John',
            'lastName' => 'Smith',
            'email' => 'individual2@example.test',
            'duplicatesChecked' => true,
        ]
    )
        ->assertCreated()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has('id')
            ->etc()
        );
});

it('dispatches the job to create the box folder', function () {
    postJson(
        uri: route('api.v2.individuals.store'),
        data: [
            'firstName' => 'John',
            'lastName' => 'Smith',
            'phone' => '0445786315',
            'email' => 'individual@example.test',
        ]
    )->assertCreated();

    Queue::assertPushed(CreateBoxFolderForCrmEntity::class);
});

it('is owned by the authenticated user', function () {
    postJson(
        uri: route('api.v2.individuals.store'),
        data: [
            'firstName' => 'John',
            'lastName' => 'Smith',
            'phone' => '0445786315',
            'email' => 'individual@example.test',
        ]
    )
        ->assertCreated()
        ->assertJson(fn (AssertableJson $json) => $json
            ->where('owner.id', $this->broker->id)
            ->etc()
        );
});

it('creates a non-sole trader by default', function () {
    postJson(
        uri: route('api.v2.individuals.store'),
        data: [
            'firstName' => 'John',
            'lastName' => 'Smith',
            'phone' => '0445786315',
            'email' => 'individual@example.test',
        ]
    )->assertCreated();

    expect(Individual::first())
        ->is_sole_trader->toBeFalse();
});

it('creates a sole trader', function () {
    postJson(
        uri: route('api.v2.individuals.store'),
        data: [
            'firstName' => 'John',
            'lastName' => 'Smith',
            'phone' => '0445786315',
            'email' => 'individual@example.test',
            'isSoleTrader' => true,
        ]
    )->assertCreated();

    expect(Individual::first())
        ->is_sole_trader->toBeTrue();
});
