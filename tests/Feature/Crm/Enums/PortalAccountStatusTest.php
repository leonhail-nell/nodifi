<?php

declare(strict_types=1);

use App\Crm\Enums\PortalAccountStatus;
use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\User;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('returns AFX for introducer users that use AFX', function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $introducerGroup = Group::factory()
        ->afx()
        ->create([
            'active' => true,
        ]);

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'is_sole_trader' => false,
        ]);

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->introducesAsGroup($introducerGroup)
        ->create();

    $introducerUser = User::factory()->active()->create([
        'default_group_id' => $introducerGroup->id,
    ]);

    $individual
        ->introducerUsers()
        ->attach($introducerUser);

    $introducerUser
        ->groups()
        ->attach($introducerGroup);

    expect(PortalAccountStatus::fromUser($introducerUser, $brokerGroup))
        ->toBe(PortalAccountStatus::AFX);
});

it('returns Unprovisioned for introducer users that are not marked as provisioned', function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $introducerGroup = Group::factory()
        ->introducer()
        ->create([
            'active' => true,
        ]);

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'is_sole_trader' => false,
        ]);

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->introducesAsGroup($introducerGroup)
        ->create();

    $introducerUser = User::factory()->inactive()->create([
        'default_group_id' => $introducerGroup->id,
        'password' => null,
    ]);

    $individual
        ->introducerUsers()
        ->attach($introducerUser);

    $introducerUser
        ->groups()
        ->attach($introducerGroup);

    expect(PortalAccountStatus::fromUser($introducerUser, $brokerGroup))
        ->toBe(PortalAccountStatus::Unprovisioned);
});

it('returns Disabled when the user is inactive and has a password', function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $introducerGroup = Group::factory()
        ->introducer()
        ->create([
            'active' => true,
        ]);

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'is_sole_trader' => false,
        ]);

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->introducesAsGroup($introducerGroup)
        ->create();

    // The user has a password, so the Unprovisioned check is skipped and falls through to Disabled.
    $introducerUser = User::factory()->inactive()->create([
        'default_group_id' => $introducerGroup->id,
    ]);

    $individual
        ->introducerUsers()
        ->attach($introducerUser);

    $introducerUser
        ->groups()
        ->attach($introducerGroup);

    expect(PortalAccountStatus::fromUser($introducerUser, $brokerGroup))
        ->toBe(PortalAccountStatus::Disabled);
});

it('returns Disabled when the user is inactive and the individual pivot is marked as provisioned', function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $introducerGroup = Group::factory()
        ->introducer()
        ->create([
            'active' => true,
        ]);

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'is_sole_trader' => false,
        ]);

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->introducesAsGroup($introducerGroup)
        ->create();

    $introducerUser = User::factory()->inactive()->create([
        'default_group_id' => $introducerGroup->id,
        'password' => null,
    ]);

    // provisioned_at being set means the account has been provisioned before, so
    // the Unprovisioned check is skipped.
    $individual
        ->introducerUsers()
        ->attach($introducerUser, ['provisioned_at' => now()]);

    $introducerUser
        ->groups()
        ->attach($introducerGroup);

    expect(PortalAccountStatus::fromUser($introducerUser, $brokerGroup))
        ->toBe(PortalAccountStatus::Disabled);
});

it('returns Disabled when the introducer group is inactive', function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $introducerGroup = Group::factory()
        ->introducer()
        ->create([
            'active' => false,
        ]);

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'is_sole_trader' => false,
        ]);

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->introducesAsGroup($introducerGroup)
        ->create();

    $introducerUser = User::factory()->active()->create([
        'default_group_id' => $introducerGroup->id,
    ]);

    $individual
        ->introducerUsers()
        ->attach($introducerUser);

    $introducerUser
        ->groups()
        ->attach($introducerGroup);

    expect(PortalAccountStatus::fromUser($introducerUser, $brokerGroup))
        ->toBe(PortalAccountStatus::Disabled);
});

it('returns Created when the user is active and has no password', function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $introducerGroup = Group::factory()
        ->introducer()
        ->create([
            'active' => true,
        ]);

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'is_sole_trader' => false,
        ]);

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->introducesAsGroup($introducerGroup)
        ->create();

    $introducerUser = User::factory()->active()->create([
        'default_group_id' => $introducerGroup->id,
        'password' => null,
    ]);

    $individual
        ->introducerUsers()
        ->attach($introducerUser);

    $introducerUser
        ->groups()
        ->attach($introducerGroup);

    expect(PortalAccountStatus::fromUser($introducerUser, $brokerGroup))
        ->toBe(PortalAccountStatus::Created);
});

it('returns Enabled when the user is active and has a password', function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $introducerGroup = Group::factory()
        ->introducer()
        ->create([
            'active' => true,
        ]);

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'is_sole_trader' => false,
        ]);

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->introducesAsGroup($introducerGroup)
        ->create();

    $introducerUser = User::factory()->active()->create([
        'default_group_id' => $introducerGroup->id,
    ]);

    $individual
        ->introducerUsers()
        ->attach($introducerUser);

    $introducerUser
        ->groups()
        ->attach($introducerGroup);

    expect(PortalAccountStatus::fromUser($introducerUser, $brokerGroup))
        ->toBe(PortalAccountStatus::Enabled);
});
