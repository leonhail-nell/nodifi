<?php

declare(strict_types=1);

use App\Models\Application\Group;
use App\Models\Crm as Models;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $broker = $this->resolveActor('user');

    $broker->groups()->attach($brokerGroup);
    $broker->defaultGroup()->associate($brokerGroup);

    actingAs($broker);

    Date::setTestNow('2022-02-01');

    Models\Collection::factory()
        ->ownedBy($broker)
        ->ownedByBrokerGroup($brokerGroup)
        ->hasIndividual()
        ->hasIndividual()
        ->create([
            'name' => 'Some Group',
        ]);

    Date::setTestNow('2023-02-01');

    Models\Collection::factory()
        ->ownedBy($broker)
        ->ownedByBrokerGroup($brokerGroup)
        ->archived()
        ->hasIndividual()
        ->hasIndividual()
        ->create([
            'name' => 'Archived Group',
        ]);

    Date::setTestNow('2024-02-01');

    Models\Collection::factory()
        ->ownedBy($broker)
        ->ownedByBrokerGroup($brokerGroup)
        ->hasIndividual()
        ->hasIndividual()
        ->create([
            'name' => 'Another Group',
        ]);

    Date::setTestNow('2025-02-01');
});

it('loads with a default view', function () {
    getJson(uri: route('api.v2.groups.index'))
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has('data.0', fn (AssertableJson $json) => $json
                ->has('id')
                ->where('name', 'Another Group')
                ->where('primaryContact', '')
                ->where('deals', 0)
                ->has('createdAt')
                ->has('updatedAt')
                ->where('isArchived', false))
            ->has('data.1', fn (AssertableJson $json) => $json
                ->has('id')
                ->where('name', 'Some Group')
                ->where('primaryContact', '')
                ->where('deals', 0)
                ->has('createdAt')
                ->has('updatedAt')
                ->where('isArchived', false))
            ->etc()
        );
});

it('sorts the collection view by ascending name order', function () {
    getJson(uri: route('api.v2.groups.index'))
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has('data', 2)
            ->where('data.0.name', 'Another Group')
            ->where('data.1.name', 'Some Group')
            ->etc()
        );
});

it('can show archived collections', function () {
    getJson(uri: route('api.v2.groups.index', [
        'showArchived' => true,
    ]))
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has('data', 3)
            ->where('data.0.name', 'Another Group')
            ->where('data.1.name', 'Archived Group')
            ->where('data.2.name', 'Some Group')
            ->etc()
        );
});

it('can filter for collections created after a certain date', function () {
    getJson(uri: route('api.v2.groups.index', [
        'createdFrom' => '2024-01-01',
    ]))
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has('data', 1)
            ->where('data.0.name', 'Another Group')
            ->etc()
        );
});

it('can filter for collections created before a certain date', function () {
    getJson(uri: route('api.v2.groups.index', [
        'createdTo' => '2024-01-01',
    ]))
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has('data', 1)
            ->where('data.0.name', 'Some Group')
            ->etc()
        );
});

it('can filter for collections created between certain dates', function () {
    getJson(uri: route('api.v2.groups.index', [
        'createdFrom' => '2024-02-01',
        'createdTo' => '2024-03-31',
    ]))
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has('data', 1)
            ->where('data.0.name', 'Another Group')
            ->etc()
        );
});

it('can search for collections by name', function () {
    getJson(uri: route('api.v2.groups.index', [
        'filter' => 'Another',
    ]))
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has('data', 1)
            ->where('data.0.name', 'Another Group')
            ->etc()
        );
});

it('can search archived collections', function () {
    getJson(uri: route('api.v2.groups.index', [
        'filter' => 'Some',
        'showArchived' => true,
    ]))
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has('data', 1)
            ->where('data.0.name', 'Some Group')
            ->etc()
        );
});

it('sorts by name descending', function () {
    getJson(uri: route('api.v2.groups.index', [
        'sort' => 'name',
        'order' => 0,
    ]))
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has('data', 2)
            ->where('data.0.name', 'Some Group')
            ->where('data.1.name', 'Another Group')
            ->etc()
        );
});

it('sorts by name ascending', function () {
    getJson(uri: route('api.v2.groups.index', [
        'sort' => 'name',
        'order' => 1,
    ]))
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has('data', 2)
            ->where('data.0.name', 'Another Group')
            ->where('data.1.name', 'Some Group')
            ->etc()
        );
});

it('sorts by created_at ascending', function () {
    getJson(uri: route('api.v2.groups.index', [
        'sort' => 'created_at',
        'order' => 1,
    ]))
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has('data', 2)
            ->where('data.0.name', 'Some Group')
            ->where('data.1.name', 'Another Group')
            ->etc()
        );
});

it('sorts by created_at descending', function () {
    getJson(uri: route('api.v2.groups.index', [
        'sort' => 'created_at',
        'order' => 0,
    ]))
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has('data', 2)
            ->where('data.0.name', 'Another Group')
            ->where('data.1.name', 'Some Group')
            ->etc()
        );
});

it('sorts by updated_at ascending', function () {
    getJson(uri: route('api.v2.groups.index', [
        'sort' => 'updated_at',
        'order' => 1,
    ]))
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has('data', 2)
            ->where('data.0.name', 'Some Group')
            ->where('data.1.name', 'Another Group')
            ->etc()
        );
});

it('sorts by updated_at descending', function () {
    getJson(uri: route('api.v2.groups.index', [
        'sort' => 'updated_at',
        'order' => 0,
    ]))
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has('data', 2)
            ->where('data.0.name', 'Another Group')
            ->where('data.1.name', 'Some Group')
            ->etc()
        );
});

it('rejects invalid sort fields', function () {
    getJson(uri: route('api.v2.groups.index', [
        'sort' => 'invalid_field',
        'order' => 1,
    ]))
        ->assertUnprocessable();
});

it('requires order when sort is provided', function () {
    getJson(uri: route('api.v2.groups.index', [
        'sort' => 'name',
    ]))
        ->assertUnprocessable();
});
