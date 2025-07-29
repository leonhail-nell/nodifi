<?php

declare(strict_types=1);

use App\Mail\Authentication\AccountCreated;
use App\Mail\Authentication\ResetPassword;
use App\Notifications\AccountCreatedNotification;
use App\Notifications\ResetPasswordNotification;
use App\User;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class)->group('Platform');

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
            function (AccountCreatedNotification $notification) use ($user) {
                return $notification->toMail($user) instanceof AccountCreated;
            }
        );
    });

    it('sends afx reset password notification', function () {
        Notification::fake();

        Url::forceRootUrl('http://asset-finance-exchange.test');

        /** @var User $user */
        $user = User::factory()->afx()->active()->create();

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
        $user = User::factory()->afx()->active()->create([
            'password' => null,
        ]);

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

        Url::forceRootUrl('http://portal.introducer.test');
        $this->setTenantDomain('introducer.test');

        /** @var User $user */
        $user = User::factory()->introducer()->active()->create();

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

        Url::forceRootUrl('http://portal.introducer.test');
        $this->setTenantDomain('introducer.test');

        /** @var User $user */
        $user = User::factory()->introducer()->active()->create([
            'password' => null,
        ]);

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

    it('sends introducer portal account created notification if no password set with no context set', function () {
        Notification::fake();

        /** @var User $user */
        $user = User::factory()->introducer()->active()->create([
            'password' => null,
        ]);

        $user->sendPasswordResetNotification('token_goes_here');

        Notification::assertCount(1);
        Notification::assertSentTo(
            $user,
            function (AccountCreatedNotification $notification) use ($user) {
                return $notification->toMail($user) instanceof AccountCreated;
            }
        );
    });
});
