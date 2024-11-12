<?php

declare(strict_types=1);

namespace Tests\Feature\Observers;

use App\Jobs\CreateDefaultAgreementsForGroup;
use App\Models\Application\ReferralHub;
use App\Models\Application\ReferralHubAgreementTerms;
use App\Observers\UserSettingObserver;
use App\User;
use Queue;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

beforeEach(function () {
    ReferralHubAgreementTerms::factory()
        ->available()
        ->create();

    $this->hub = ReferralHub::factory()
        ->open()
        ->create([
            'name' => 'LMG Asset Finance',
            'automatically_create_default_agreement' => true,
        ]);

    $this->user = User::factory()->active()->groupAppManager()->withDefaultGroup([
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
});

describe(UserSettingObserver::class, function () {
    it('will create default agreements for the group if user has correct setting set', function () {
        Queue::fake();

        $this->user->userSetting->update([
            'can_execute_referral_hub_agreement' => true,
        ]);

        Queue::assertPushed(CreateDefaultAgreementsForGroup::class);
    });

    it('will not fire the job to create default agreements if user setting set to false', function () {
        Queue::fake();

        $this->user->userSetting->update([
            'can_execute_referral_hub_agreement' => false,
        ]);

        Queue::assertNotPushed(CreateDefaultAgreementsForGroup::class);
    });
});
