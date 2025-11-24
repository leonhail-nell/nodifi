<?php

declare(strict_types=1);

use App\Crm\Organisations\Actions\CheckForDuplicates;
use App\Models\Application\Group;
use App\Models\Crm\Organisation;
use App\User;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('does not include result from other groups', function () {
    $user = User::factory()->newcrm()->create();

    $otherGroup = Group::factory()->newcrm()->create();

    Organisation::factory()
        ->ownedByBrokerGroup($otherGroup)
        ->create([
            'abn' => '111',
            'acn' => '222',
            'legal_name' => 'Same Business Pty Ltd',
            'business_name' => 'Same Business',
        ]);

    expect(app(CheckForDuplicates::class)->__invoke(
        ownedByBrokerGroup: $user->defaultGroup,
        abn: '111',
        acn: '222',
        legalName: 'Same Business Pty Ltd',
        businessName: 'Same Business',
    ))->toBeEmpty();
});

it('identifies organisations with the same abn', function () {
    $user = User::factory()->newcrm()->create();

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create([
            'abn' => '111',
            'acn' => '222',
            'legal_name' => 'Same Business Pty Ltd',
            'business_name' => 'Same Business',
        ]);

    Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create([
            'abn' => '999',
            'acn' => '000',
            'legal_name' => 'Not This One Pty Ltd',
            'business_name' => 'Not This One',
        ]);

    expect(app(CheckForDuplicates::class)->__invoke(
        ownedByBrokerGroup: $user->defaultGroup,
        abn: '111',
        acn: '123',
        legalName: 'Different Business Pty Ltd',
        businessName: 'Different Business',
    ))
        ->toHaveCount(1)
        ->toContainOnlyInstancesOf(Organisation::class)
        ->get(0)->id->toBe($organisation->id);
});

it('identifies organisations with the same acn', function () {
    $user = User::factory()->newcrm()->create();

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create([
            'abn' => '111',
            'acn' => '222',
            'legal_name' => 'Same Business Pty Ltd',
            'business_name' => 'Same Business',
        ]);

    Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create([
            'abn' => '999',
            'acn' => '000',
            'legal_name' => 'Not This One Pty Ltd',
            'business_name' => 'Not This One',
        ]);

    expect(app(CheckForDuplicates::class)->__invoke(
        ownedByBrokerGroup: $user->defaultGroup,
        abn: '123',
        acn: '222',
        legalName: 'Different Business Pty Ltd',
        businessName: 'Different Business',
    ))
        ->toHaveCount(1)
        ->toContainOnlyInstancesOf(Organisation::class)
        ->get(0)->id->toBe($organisation->id);
});

it('identifies organisations with the same legal name', function () {
    $user = User::factory()->newcrm()->create();

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create([
            'abn' => '111',
            'acn' => '222',
            'legal_name' => 'Same Business Pty Ltd',
            'business_name' => 'Same Business',
        ]);

    Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create([
            'abn' => '999',
            'acn' => '000',
            'legal_name' => 'Not This One Pty Ltd',
            'business_name' => 'Not This One',
        ]);

    expect(app(CheckForDuplicates::class)->__invoke(
        ownedByBrokerGroup: $user->defaultGroup,
        abn: '123',
        acn: '123',
        legalName: 'same business PTY LTD',
        businessName: 'Different Business',
    ))
        ->toHaveCount(1)
        ->toContainOnlyInstancesOf(Organisation::class)
        ->get(0)->id->toBe($organisation->id);
});

it('identifies organisations with the same business name', function () {
    $user = User::factory()->newcrm()->create();

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create([
            'abn' => '111',
            'acn' => '222',
            'legal_name' => 'Same Business Pty Ltd',
            'business_name' => 'Same Business',
        ]);

    Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create([
            'abn' => '999',
            'acn' => '000',
            'legal_name' => 'Not This One Pty Ltd',
            'business_name' => 'Not This One',
        ]);

    expect(app(CheckForDuplicates::class)->__invoke(
        ownedByBrokerGroup: $user->defaultGroup,
        abn: '123',
        acn: '123',
        legalName: 'Different Business Pty Ltd',
        businessName: 'SaMe bUsInEsS',
    ))
        ->toHaveCount(1)
        ->toContainOnlyInstancesOf(Organisation::class)
        ->get(0)->id->toBe($organisation->id);
});
