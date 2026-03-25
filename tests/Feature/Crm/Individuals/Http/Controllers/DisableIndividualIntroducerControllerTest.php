<?php

declare(strict_types=1);

use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\User;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;

uses(TenantedTestCase::class);

it('disables an introducer and their account', function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $broker = User::factory()->create();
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

    $user->userSetting->update([
        'introducer' => true,
        'introducer_support' => true,
    ]);

    actingAs($broker)
        ->postJson(
            uri: route('api.v2.individuals.introducers.disable-introducer', [
                'individual' => $individual->id,
                'introducerUser' => $user->id,
            ]),
        )
        ->assertNoContent();

    expect($user->fresh())
        ->active->toBe(0);

    expect($user->userSetting->fresh())
        ->introducer->toBe(0)
        ->introducer_support->toBe(0);
});

it('disables an introducer who is only an introducer', function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $broker = User::factory()->create();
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

    $user->userSetting->update([
        'introducer' => true,
        'introducer_support' => false,
    ]);

    actingAs($broker)
        ->postJson(
            uri: route('api.v2.individuals.introducers.disable-introducer', [
                'individual' => $individual->id,
                'introducerUser' => $user->id,
            ]),
        )
        ->assertNoContent();

    expect($user->fresh())
        ->active->toBe(0);

    expect($user->userSetting->fresh())
        ->introducer->toBe(0)
        ->introducer_support->toBe(0);
});

it('denies disabling introducer for asset finance exchange introducers', function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $broker = User::factory()->create();
    $broker->groups()->attach($brokerGroup);
    $broker->defaultGroup()->associate($brokerGroup)->save();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create();

    $afxGroup = Group::factory()->afx()->create();

    $user = User::factory()->create([
        'active' => true,
        'default_group_id' => $afxGroup->id,
    ]);
    $user->individuals()->attach($individual);

    $user->userSetting->update([
        'introducer' => true,
        'introducer_support' => true,
    ]);

    actingAs($broker)
        ->postJson(
            uri: route('api.v2.individuals.introducers.disable-introducer', [
                'individual' => $individual->id,
                'introducerUser' => $user->id,
            ]),
        )
        ->assertForbidden();

    expect($user->fresh())
        ->active->toBe(1);

    expect($user->userSetting->fresh())
        ->introducer->toBe(1)
        ->introducer_support->toBe(1);
});
