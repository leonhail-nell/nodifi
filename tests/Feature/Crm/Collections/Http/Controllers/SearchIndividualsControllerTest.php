<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Crm\Collection;
use App\Models\Crm\Individual;
use App\Values\AustralianPhoneNumber;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $this->broker = $this->resolveActor('user');

    $this->broker->groups()->attach($brokerGroup);
    $this->broker->defaultGroup()->associate($brokerGroup);

    $this->application = Application::factory()
        ->owned($this->broker)
        ->create();

    Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'first_name' => 'Thomas',
            'middle_name' => 'James',
            'preferred_name' => null,
            'last_name' => 'Miller',
            'phone' => AustralianPhoneNumber::make('0400 123 456'),
            'email' => 'thomas.miller@individual.test',
            'introducer_primary_email' => 'thomas.miller@introducer.test',
        ]);

    Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'first_name' => 'John',
            'middle_name' => 'King',
            'preferred_name' => null,
            'last_name' => 'Smith',
            'phone' => AustralianPhoneNumber::make('0400 789 101'),
            'email' => 'john.smith@individual.test',
            'introducer_secondary_email' => 'john.smith@introducer.test',
        ]);

    Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'first_name' => 'Geraldine',
            'middle_name' => 'Tracy',
            'preferred_name' => null,
            'last_name' => 'Willow',
            'phone' => AustralianPhoneNumber::make('0400 112 131'),
            'email' => 'geraldine.willow@individual.test',
        ]);

    Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->archived()
        ->create([
            'first_name' => 'Alice',
            'middle_name' => 'Denise',
            'preferred_name' => null,
            'last_name' => 'Harper',
            'phone' => AustralianPhoneNumber::make('0400 415 161'),
            'email' => 'alice.harper@individual.test',
        ]);

    $this->collection = Collection::factory()
        ->ownedBy($this->broker)
        ->ownedByBrokerGroup($brokerGroup)
        ->create();

    actingAs($this->broker);
});

it('gets a list of individuals', function () {
    getJson(
        uri: route('api.v2.groups.members.search', [
            'collection' => $this->collection->id,
        ]),
    )
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has('data.0', fn (AssertableJson $json) => $json
                ->has('id')
                ->where('name', 'Geraldine Tracy Willow')
                ->where('phone', '0400112131')
                ->where('email', 'geraldine.willow@individual.test')
            )
            ->has('data.1', fn (AssertableJson $json) => $json
                ->has('id')
                ->where('name', 'John King Smith')
                ->where('phone', '0400789101')
                ->where('email', 'john.smith@individual.test')
            )
            ->has('data.2', fn (AssertableJson $json) => $json
                ->has('id')
                ->where('name', 'Thomas James Miller')
                ->where('phone', '0400123456')
                ->where('email', 'thomas.miller@individual.test')
            )
            ->etc()
        );
});

it('does not list archived individuals', function () {
    getJson(
        uri: route('api.v2.groups.members.search', [
            'collection' => $this->collection->id,
        ]),
    )
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has('data', 3)
            ->where('data.0.name', 'Geraldine Tracy Willow')
            ->where('data.1.name', 'John King Smith')
            ->where('data.2.name', 'Thomas James Miller')
            ->etc()
        );
});

it('can search by first name', function () {
    getJson(
        uri: route('api.v2.groups.members.search', [
            'collection' => $this->collection->id,
            'filter' => 'Thomas',
        ]),
    )
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has('data', 1)
            ->where('data.0.name', 'Thomas James Miller')
            ->etc()
        );
});

it('can search by last name', function () {
    getJson(
        uri: route('api.v2.groups.members.search', [
            'collection' => $this->collection->id,
            'filter' => 'Willow',
        ]),
    )
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has('data', 1)
            ->where('data.0.name', 'Geraldine Tracy Willow')
            ->etc()
        );
});

it('can search by phone number', function () {
    getJson(
        uri: route('api.v2.groups.members.search', [
            'collection' => $this->collection->id,
            'filter' => '456',
        ]),
    )
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has('data', 1)
            ->where('data.0.name', 'Thomas James Miller')
            ->etc()
        );
});

it('can search by individual email address', function () {
    getJson(
        uri: route('api.v2.groups.members.search', [
            'collection' => $this->collection->id,
            'filter' => 'john.smith',
        ]),
    )
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has('data', 1)
            ->where('data.0.name', 'John King Smith')
            ->etc()
        );
});

it('can search by introducer email addresses', function () {
    getJson(
        uri: route('api.v2.groups.members.search', [
            'collection' => $this->collection->id,
            'filter' => '@introducer.test',
        ]),
    )
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has('data', 2)
            ->where('data.0.name', 'John King Smith')
            ->where('data.1.name', 'Thomas James Miller')
            ->etc()
        );
});

it('excludes individuals who are already members of the collection', function () {
    $newMember = Individual::where('first_name', 'Thomas')->first();
    $this->collection->individualMembers()->attach($newMember);

    getJson(
        uri: route('api.v2.groups.members.search', [
            'collection' => $this->collection->id,
        ]),
    )
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has('data', 2)
            ->where('data.0.name', 'Geraldine Tracy Willow')
            ->where('data.1.name', 'John King Smith')
            ->etc()
        );
});
