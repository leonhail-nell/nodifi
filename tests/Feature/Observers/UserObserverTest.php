<?php

declare(strict_types=1);

namespace Tests\Feature\Observers;

use App\Jobs\Salesforce\SendSubscriptionToLevin;
use App\Nodifi\Enum\RoleName;
use App\Observers\UserObserver;
use App\User;
use Laravel\Nova\Http\Requests\NovaRequest;
use Queue;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

beforeEach(function () {
    $this->user = User::factory()->groupAppManager()->withDefaultGroup([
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
    it('returns early if conditions are not met', function () {
        config()->set('features.provision_users_via_nodifi.enabled', false);

        Queue::fake();

        // Bind a fake NovaRequest into the container so `Nova::whenServing()` returns `true`
        app()->bind(NovaRequest::class);

        $this->user->email = 'some_new_email@nodifi.test';
        $this->user->save();

        Queue::assertNothingPushed();
    });

    it('will submit send a fake subscription to levin', function () {
        config()->set('features.provision_users_via_nodifi.enabled', true);

        Queue::fake();

        // Bind a fake NovaRequest into the container so `Nova::whenServing()` returns `true`
        app()->bind(NovaRequest::class);

        $this->user->email = 'some_new_email@nodifi.test';
        $this->user->save();

        Queue::assertPushed(SendSubscriptionToLevin::class);
    });

    it('assigns the `registered` role when the user is created', function () {
        expect($this->user->hasRole(RoleName::Registered))->toBeTrue();
    });

    it('will not dispatch the job if user has no settings', function () {
        config()->set('features.provision_users_via_nodifi.enabled', true);

        Queue::fake();

        // Bind a fake NovaRequest into the container so `Nova::whenServing()` returns `true`
        app()->bind(NovaRequest::class);

        $this->user->userSetting()->delete();

        $this->user->fresh()->email = 'some_new_email@nodifi.test';
        $this->user->save();

        Queue::assertNothingPushed();
    });
});
