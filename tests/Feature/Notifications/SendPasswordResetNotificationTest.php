<?php

declare(strict_types=1);

use App\Mail\Authentication\AccountCreated;
use App\Mail\Authentication\ResetPassword;
use App\Notifications\AccountCreatedNotification;
use App\Notifications\ResetPasswordNotification;
use App\User;
use Database\Seeders\PlatformsSeeder;
use Tests\TenantedTestCase;
use Illuminate\Support\Facades\URL;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

afterEach(function () {
    $this->setTenantDomain('nodifi.testing.localhost');
    $this->prepareDomain();
});

describe(User::class, function () {
    it('sends reset password notification', function () {
        Notification::fake();

        Url::forceRootUrl('http://nodifi-portal.test');

        /** @var User $user */
        $user = $this->resolveActor('user');

        postJson(route('password.email'), [
            'email' => $user->email,
        ])->assertOk();

        Notification::assertCount(1);
        Notification::assertSentTo(
            $user,
            function (ResetPasswordNotification $notification) use ($user) {
                return $notification->toMail($user) instanceof ResetPassword;
            }
        );
    });

    it('sends reset password notification if no password set', function () {
        Notification::fake();

        Url::forceRootUrl('http://nodifi-portal.test');

        /** @var User $user */
        $user = $this->resolveActor('user');
        $user->password = null;
        $user->save();

        postJson(route('password.email'), [
            'email' => $user->email,
        ])->assertOk();

        Notification::assertCount(1);
        Notification::assertSentTo(
            $user,
            function (ResetPasswordNotification $notification) use ($user) {
                return $notification->toMail($user) instanceof ResetPassword;
            }
        );
    });

    it('sends afx reset password notification', function () {
        Notification::fake();

        Url::forceRootUrl('http://asset-finance-exchange.test');

        /** @var User $user */
        $user = $this->resolveActor('user');

        postJson(route('password.email'), [
            'email' => $user->email,
        ])->assertOk();

        Notification::assertCount(1);
        Notification::assertSentTo(
            $user,
            function (ResetPasswordNotification $notification) use ($user) {
                return $notification->toMail($user)->view === 'emails.templates.asset-finance-exchange.reset-password';
            }
        );
    });

    it('sends afx reset password notification if no password set', function () {
        Notification::fake();

        Url::forceRootUrl('http://asset-finance-exchange.test');

        /** @var User $user */
        $user = $this->resolveActor('user');
        $user->password = null;
        $user->save();

        postJson(route('password.email'), [
            'email' => $user->email,
        ])->assertOk();

        Notification::assertCount(1);
        Notification::assertSentTo(
            $user,
            function (ResetPasswordNotification $notification) use ($user) {
                return $notification->toMail($user)->view === 'emails.templates.asset-finance-exchange.reset-password';
            }
        );
    });

    it('sends introducer portal reset password notification', function () {
        Notification::fake();

        Url::forceRootUrl('http://pilot.introducer-portal.test');
        $this->setTenantDomain('introducer-portal.test');

        /** @var User $user */
        $user = $this->resolveActor('user');

        postJson(route('password.email'), [
            'email' => $user->email,
        ])->assertOk();

        Notification::assertCount(1);
        Notification::assertSentTo(
            $user,
            function (ResetPasswordNotification $notification) use ($user) {
                return $notification->toMail($user) instanceof ResetPassword;
            }
        );
    });

    it('sends introducer portal account created notification if no password set', function () {
        Notification::fake();

        Url::forceRootUrl('http://pilot.introducer-portal.test');
        $this->setTenantDomain('introducer-portal.test');

        /** @var User $user */
        $user = $this->resolveActor('user');
        $user->password = null;
        $user->save();

        postJson(route('password.email'), [
            'email' => $user->email,
        ])->assertOk();

        Notification::assertCount(1);
        Notification::assertSentTo(
            $user,
            function (AccountCreatedNotification $notification) use ($user) {
                return $notification->toMail($user) instanceof AccountCreated;
            }
        );
    });
});
