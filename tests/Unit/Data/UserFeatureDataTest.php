<?php

declare(strict_types=1);

use App\Data\UserFeatureData;
use App\User;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('resolves truth-ey features from a user', function () {
    $user = User::factory()
        ->withDefaultGroup()
        ->create([
            'email' => 'foo@nodifi.com.au',
        ]);

    $user->defaultGroup->settings->canUseEquifax = true;
    $user->defaultGroup->save();

    $user->userSetting->update([
        'can_select_application' => true,
        'can_select_tnf' => true,
        'can_select_quote' => true,
        'can_select_scenario' => true,
        'can_select_integrations' => true,
        'can_use_application_forms' => true,
    ]);

    expect(UserFeatureData::fromUser($user))
        ->applications->toBeTrue()
        ->tickAndFlicks->toBeTrue()
        ->quotes->toBeTrue()
        ->scenarios->toBeTrue()
        ->equifax->toBeTrue()
        ->integrations->toBeTrue()
        ->internalUserFeatures->toBeTrue()
        ->applicationForms->toBeTrue();
});

it('resolves false-ey features from a user', function () {
    $user = User::factory()
        ->withDefaultGroup()
        ->create([
            'email' => 'foo@bar.com.au',
        ]);

    $user->defaultGroup->settings->canUseEquifax = false;
    $user->defaultGroup->save();

    $user->userSetting->update([
        'can_select_application' => false,
        'can_select_tnf' => false,
        'can_select_quote' => false,
        'can_select_scenario' => false,
        'can_select_integrations' => false,
        'can_use_application_forms' => false,
    ]);

    expect(UserFeatureData::fromUser($user))
        ->applications->toBeFalse()
        ->tickAndFlicks->toBeFalse()
        ->quotes->toBeFalse()
        ->scenarios->toBeFalse()
        ->equifax->toBeFalse()
        ->integrations->toBeFalse()
        ->internalUserFeatures->toBeFalse()
        ->applicationForms->toBeFalse();
});

it('resolves equifax access based on group crm_id or if enabled', function () {
    $user = User::factory()
        ->withDefaultGroup([
            'mycrm_id' => '12324',
        ])
        ->create([
            'email' => 'foo@bar.com.au',
        ]);

    $user->defaultGroup->settings->canUseEquifax = false;
    $user->defaultGroup->save();

    expect(UserFeatureData::fromUser($user))
        ->equifax->toBeTrue();
});
