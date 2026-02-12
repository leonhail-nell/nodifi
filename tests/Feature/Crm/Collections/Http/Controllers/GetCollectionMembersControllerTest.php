<?php

declare(strict_types=1);

use App\Models\Application\Group;
use App\Models\Crm as Models;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\getJson;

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

    getJson(uri: route('api.v2.groups.members.index', [
        'collection' => $collection->id,
    ]))
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has(0, fn (AssertableJson $json) => $json
                ->where('id', $individual2->id)
                ->where('name', 'Another Individual')
                ->where('contactType', 'Individual')
            )
            ->has(1, fn (AssertableJson $json) => $json
                ->where('id', $individual1->id)
                ->where('name', 'Some Individual')
                ->where('contactType', 'Individual')
            )
        );
});
