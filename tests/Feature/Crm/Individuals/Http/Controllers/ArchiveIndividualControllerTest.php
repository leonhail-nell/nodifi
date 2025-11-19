<?php

declare(strict_types=1);

use App\Models\Application\Group;
use App\Models\Crm\Individual;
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

    $this->individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'first_name' => 'John',
            'last_name' => 'Smith',
        ]);

    actingAs($this->broker);
});

it('can archive an existing individual', function () {
    postJson(
        uri: route('api.v2.individuals.archive', [
            'individual' => $this->individual->id,
        ]),
    )->assertNoContent();

    expect($this->individual->refresh())->is_archived->toBeTrue();
});

it('does not overwrite an existing archived_at timestamp', function () {
    Date::setTestNow(Date::create(2025));

    $this->individual->update(['archived_at' => Date::create(2024, 7, 14)]);

    postJson(
        uri: route('api.v2.individuals.archive', [
            'individual' => $this->individual->id,
        ]),
    )->assertNoContent();

    expect($this->individual->refresh())
        ->is_archived->toBeTrue()
        ->archived_at->toEqual(Date::create(2024, 7, 14));
});
