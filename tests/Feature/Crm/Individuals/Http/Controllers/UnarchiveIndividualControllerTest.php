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
            'archived_at' => Date::create(2025, 7, 14),
        ]);

    actingAs($this->broker);
});

it('can archive an existing individual', function () {
    postJson(
        uri: route('api.v2.individuals.unarchive', [
            'individual' => $this->individual->id,
        ]),
    )->assertNoContent();

    expect($this->individual->refresh())->is_archived->toBeFalse();
});
