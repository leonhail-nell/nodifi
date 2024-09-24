<?php

declare(strict_types=1);

namespace Tests\Feature\Jobs\Salesforce;

use App\Jobs\Salesforce\SendSubscriptionToLevin;
use App\MyCRM\Subscription\Data\Subscription;
use App\User;
use Mockery;
use Mockery\MockInterface;
use Tests\Concerns\MocksForrest;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class, MocksForrest::class);

beforeEach(function () {
    $this->user = User::factory()->groupAppManager()->withDefaultGroup([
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

describe(SendSubscriptionToLevin::class, function () {
    it('sends a payload to levin for a user', function () {
        $this->mockLevin(function (MockInterface $mock) {
            $mock->shouldReceive('custom')->with(
                '/LoanMarket/',
                Mockery::on(function (array $argument) {
                    return $argument['method'] === 'POST'
                        && isset($argument['json'])
                        && $argument['json'] instanceof Subscription;
                })
            )->once();
        });

        SendSubscriptionToLevin::dispatchForUser($this->user);
    });

    it('sends a payload to levin for a subscription', function () {
        $this->mockLevin(function (MockInterface $mock) {
            $mock->shouldReceive('custom')->with(
                '/LoanMarket/',
                Mockery::on(function (array $argument) {
                    return $argument['method'] === 'POST'
                        && isset($argument['json'])
                        && $argument['json'] instanceof Subscription;
                })
            )->once();
        });

        $data = test()->fixture('mycrm/subscription/package');
        $subscription = Subscription::fromArray(data_get($data, 'data.attributes.input'));

        SendSubscriptionToLevin::dispatchForSubscription($subscription);
    });
});
