<?php

declare(strict_types=1);

namespace Tests\Feature\MyCRM\Subscription\Actions;

use App\Exceptions\UserException;
use App\MyCRM\Subscription\Actions\CreateSubscriptionFromUserAndGroup;
use App\MyCRM\Subscription\Data\Subscription;
use App\User;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe(CreateSubscriptionFromUserAndGroup::class, function () {
    it('throws if no default group', function () {
        app(CreateSubscriptionFromUserAndGroup::class)
            ->__invoke(User::factory()->create());
    })->expectException(UserException::class);

    it('creates a fake subscription from an existing user and group', function () {
        $user = User::factory()->groupAppManager()->withDefaultGroup([
            'mycrm_id' => '27523',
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
            'mycrm_id' => '7018590',
            'broker_manager' => 'AnneMarie DXXXXo',
            'birthday' => '1993-07-14',
            'contractor_abn' => '11111111111',
        ]);

        $user->userSetting->create([
            'bid' => true,
            'introducer' => true,
            'introducer_support' => true,
            'can_execute_referral_hub_agreement' => true,
            'locked_rate' => true,
            'locked_discount' => 2,
            'asset_broker' => false,
        ]);

        /** @var Subscription $subscription */
        $subscription = app(CreateSubscriptionFromUserAndGroup::class)->__invoke($user);

        expect($subscription->business)
            ->inboundPartnerId->toBe($user->defaultGroup->id)
            ->abn->toBe('55660252451')
            ->partnerName->toBe('One Ledger Finance Pty Ltd')
            ->legalBusinessName->toBe('One Ledger Finance Pty Ltd')
            ->registeredName->toBe('One Ledger Finance Pty Ltd')
            ->brandingColor->toBeEmpty()
            ->logoUrl->toBeEmpty()
            ->bidFlow->toBeFalse()
            ->rateLock->toBeFalse()
            ->discountLock->toBe(0)
            ->loanMarket->toBeFalse()
            ->enterpriseId->toBeNull()
            ->phone->toBe('0888888888')
            ->email->toBe('oneledgerfinance@nodifi.test')
            ->and($subscription->user)
            ->firstName->toBe('Stewart')
            ->lastName->toBe('Malik')
            ->email->toBe('stewart.malik@nodifi.test')
            ->phone->toBe('0400000000')
            ->partnerRefNumber->toBe($user->id)
            ->introducer->toBeFalse()
            ->support->toBeFalse()
            ->groupManager->toBeTrue()
            ->birthDate->toBeNull()
            ->middleName->toBeNull()
            ->jobTitle->toBeNull()
            ->contractorAbn->toBe('11111111111')
            ->acrNumber->toBeNull()
            ->creditRepEmployee->toBeNull()
            ->brokerManager->toBe('AnneMarie DXXXXo')
            ->and($subscription->address)
            ->streetNumber->toBeNull()
            ->streetName->toBeNull()
            ->streetType->toBeNull()
            ->suburb->toBe('Adelaide')
            ->state->toBe('South Australia')
            ->postCode->toBe('5000');
    });
});
