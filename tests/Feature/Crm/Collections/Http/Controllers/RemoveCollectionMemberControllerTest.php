<?php

declare(strict_types=1);

use App\Models\Application\Group;
use App\Models\Crm as Models;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\deleteJson;

uses(TenantedTestCase::class);

it('displays a list of collection members', function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $broker = $this->resolveActor('user');

    $broker->groups()->attach($brokerGroup);
    $broker->defaultGroup()->associate($brokerGroup);

    actingAs($broker);

    $collection = Models\Collection::factory()
        ->ownedBy($broker)
        ->ownedByBrokerGroup($brokerGroup)
        ->hasIndividual($individual1 = Models\Individual::factory()
            ->ownedByBrokerGroup($brokerGroup)
            ->create([
                'first_name' => 'Some',
                'middle_name' => null,
                'preferred_name' => null,
                'last_name' => 'Individual',
            ])
        )
        ->hasIndividual($individual2 = Models\Individual::factory()
            ->ownedByBrokerGroup($brokerGroup)
            ->create([
                'first_name' => 'Another',
                'middle_name' => null,
                'preferred_name' => null,
                'last_name' => 'Individual',
            ])
        )
        ->create([
            'name' => 'Some Group',
        ]);

    expect($collection->refresh()->individualMembers)
        ->toHaveCount(2);

    deleteJson(uri: route('api.v2.groups.members.destroy', [
        'collection' => $collection->id,
        'individual' => $individual2->id,
    ]))->assertNoContent();

    expect($collection->refresh()->individualMembers)
        ->toHaveCount(1)
        ->first()->id->toBe($individual1->id);
});
