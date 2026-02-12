<?php

declare(strict_types=1);

use App\Models\Application\Group;
use App\Models\Crm\Collection;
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

    $this->collection = Collection::factory()
        ->ownedBy($this->broker)
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'archived_at' => Date::create(2025, 7, 14),
        ]);

    actingAs($this->broker);
});

it('can unarchive an existing archived collection', function () {
    postJson(
        uri: route('api.v2.groups.unarchive', [
            'collection' => $this->collection->id,
        ]),
    )->assertNoContent();

    expect($this->collection->refresh())->is_archived->toBeFalse();
});
