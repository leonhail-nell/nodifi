<?php

declare(strict_types=1);

namespace Tests\Feature\Observers;

use App\Nodifi\Enum\RoleName;
use App\Observers\UserObserver;
use App\User;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

beforeEach(function () {
    $this->user = User::factory()->groupAppManager()->active()->withDefaultGroup([
        'abn' => '55660252451',
        'name' => 'One Ledger Finance Pty Ltd',
        'phone' => '0888888888',
        'email' => 'oneledgerfinance@nodifi.test',
        'legal_name' => 'One Ledger Finance Pty Ltd',
        'address' => 'Level 5, 151 Pirie Street',
        'suburb' => 'Adelaide',
        'state' => 'SA',
        'postcode' => '5000',
    ])->create([
        'first_name' => 'Stewart',
        'last_name' => 'Malik',
        'username' => 'stewart.malik',
        'email' => 'stewart.malik@nodifi.test',
        'phone' => '0400000000',
        'broker_manager' => 'AnneMarie DXXXXo',
        'birthday' => '1993-07-14',
        'contractor_abn' => '11111111111',
    ]);

    $this->user->userSetting->create([
        'bid' => true,
        'introducer' => true,
        'introducer_support' => true,
        'can_execute_referral_hub_agreement' => true,
        'locked_rate' => true,
        'locked_discount' => 2,
        'asset_broker' => false,
    ]);
});

describe(UserObserver::class, function () {
    it('assigns the `registered` role when the user is created', function () {
        expect($this->user->hasRole(RoleName::Registered))->toBeTrue();
    });
});
