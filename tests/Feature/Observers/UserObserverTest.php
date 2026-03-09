<?php

declare(strict_types=1);

namespace Tests\Feature\Observers;

use App\Nodifi\Enum\RoleName;
use App\NodifiCRM\Jobs\SyncUserStatusToNodifiCRM;
use App\Notifications\UserStatusNotification;
use App\Observers\UserObserver;
use App\User;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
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

    it('dispatches job when user status is updated', function () {
        Queue::fake();
        Notification::fake();

        $user = User::factory()->inactive()->nodifi()->create();

        $user->update(['active' => true]);

        Queue::assertPushed(SyncUserStatusToNodifiCRM::class);
    });

    it('sends notification when user status is updated', function (
        bool $isActive,
        string $expected,
    ) {
        Queue::fake();
        Notification::fake();
        config(['services.slack.notifications.deactivation_channel' => 'https://slack/services/test']);

        $user = User::factory()->nodifi()->create([
            'active' => $isActive ? false : true,
        ]);

        $user->update([
            'active' => $isActive,
            'email' => 'anne.smith@test.com',
        ]);

        Notification::assertSentOnDemand(
            UserStatusNotification::class,
            function ($notification, $channels, $notifiable) use ($user, $expected) {
                $slackMessage = $notification->toSlack($notifiable)->toArray();

                return $slackMessage['blocks'][0]['text']['text'] === sprintf('🚨 %s (%s) %s', $user->name, 'anne.smith@test.com', $expected);
            });

        Queue::assertPushed(SyncUserStatusToNodifiCRM::class);
    })->with([
        'Deactivate User' => [
            false,
            'Deactivated',
        ],
        'Restore User' => [
            true,
            'Activated',
        ],
    ]);
});
