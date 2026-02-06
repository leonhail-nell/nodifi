<?php

declare(strict_types=1);

use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\User;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;

uses(TenantedTestCase::class);

it('enables an inactive user account', function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $broker = $this->resolveActor('user');
    $broker->groups()->attach($brokerGroup);
    $broker->defaultGroup()->associate($brokerGroup)->save();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create();

    $introducerGroup = Group::factory()->newcrm()->create();

    $user = User::factory()->create([
        'active' => false,
        'default_group_id' => $introducerGroup->id,
    ]);
    $user->individuals()->attach($individual);

    actingAs($broker)
        ->postJson(
            uri: route('api.v2.individuals.introducers.enable-account', [
                'individual' => $individual->id,
                'introducerUser' => $user->id,
            ]),
        )
        ->assertNoContent();

    expect($user->fresh())
        ->active->toBe(1);
});

it('enables a user account that is already active', function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $broker = $this->resolveActor('user');
    $broker->groups()->attach($brokerGroup);
    $broker->defaultGroup()->associate($brokerGroup)->save();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create();

    $introducerGroup = Group::factory()->newcrm()->create();

    $user = User::factory()->create([
        'active' => true,
        'default_group_id' => $introducerGroup->id,
    ]);
    $user->individuals()->attach($individual);

    actingAs($broker)
        ->postJson(
            uri: route('api.v2.individuals.introducers.enable-account', [
                'individual' => $individual->id,
                'introducerUser' => $user->id,
            ]),
        )
        ->assertNoContent();

    expect($user->fresh())
        ->active->toBe(1);
});

it('does not enable user account when user is not associated with the individual', function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $broker = $this->resolveActor('user');
    $broker->groups()->attach($brokerGroup);
    $broker->defaultGroup()->associate($brokerGroup)->save();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create();

    $introducerGroup = Group::factory()->newcrm()->create();

    $user = User::factory()->create([
        'active' => false,
        'default_group_id' => $introducerGroup->id,
    ]);

    actingAs($broker)
        ->postJson(
            uri: route('api.v2.individuals.introducers.enable-account', [
                'individual' => $individual->id,
                'introducerUser' => $user->id,
            ]),
        )
        ->assertNotFound();

    expect($user->fresh())
        ->active->toBe(0);
});

it('enables user account when user is associated with multiple individuals', function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $broker = $this->resolveActor('user');
    $broker->groups()->attach($brokerGroup);
    $broker->defaultGroup()->associate($brokerGroup)->save();

    $individual1 = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create();

    $individual2 = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create();

    $introducerGroup = Group::factory()->newcrm()->create();

    $user = User::factory()->create([
        'active' => false,
        'default_group_id' => $introducerGroup->id,
    ]);
    $user->individuals()->attach([$individual1->id, $individual2->id]);

    actingAs($broker)
        ->postJson(
            uri: route('api.v2.individuals.introducers.enable-account', [
                'individual' => $individual1->id,
                'introducerUser' => $user->id,
            ]),
        )
        ->assertNoContent();

    expect($user->fresh())
        ->active->toBe(1)
        ->individuals->toHaveCount(2);
});

it('denies enabling account for asset finance exchange introducers', function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $broker = $this->resolveActor('user');
    $broker->groups()->attach($brokerGroup);
    $broker->defaultGroup()->associate($brokerGroup)->save();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create();

    $afxGroup = Group::factory()->afx()->create();

    $user = User::factory()->create([
        'active' => false,
        'default_group_id' => $afxGroup->id,
    ]);
    $user->individuals()->attach($individual);

    actingAs($broker)
        ->postJson(
            uri: route('api.v2.individuals.introducers.enable-account', [
                'individual' => $individual->id,
                'introducerUser' => $user->id,
            ]),
        )
        ->assertForbidden();

    expect($user->fresh())
        ->active->toBe(0);
});
