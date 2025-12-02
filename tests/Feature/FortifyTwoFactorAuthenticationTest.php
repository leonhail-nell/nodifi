<?php

declare(strict_types=1);

use App\Actions\Fortify\ConfirmTwoFactor;
use App\Enums\Crm;
use App\Enums\Platform;
use App\Models\Application\Group;
use App\Models\Application\PlatformDomain;
use App\Notifications\TwoFactorCodeNotification;
use App\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Context;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Session;
use Laravel\Fortify\Actions\EnableTwoFactorAuthentication;
use Laravel\Fortify\Contracts\TwoFactorAuthenticationProvider;
use Laravel\Fortify\Fortify;
use Tests\TenantedTestCase;

use function Pest\Laravel\partialMock;
use function Pest\Laravel\post;
use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

describe('Enforce two-factor using Fortify', function () {
    it('redirects to two factor setup if the user is a b2b user without 2fa confirmed', function () {
        config(['features.enforce_2fa.enabled' => true]);

        $user = User::factory()->b2b()->create([
            'username' => 'testing.2fa',
            'active' => true,
            'password' => Hash::make('secret'),
        ]);

        enable2fa($user);

        post('login', [
            'email' => 'testing.2fa',
            'password' => 'secret',
        ])
            ->assertRedirect('two-factor-setup');
    });

    it('redirects to two factor code if the user has 2fa confirmed', function () {
        config(['features.enforce_2fa.enabled' => true]);

        $user = User::factory()->b2b()->create([
            'username' => 'testing.2fa',
            'active' => true,
            'password' => Hash::make('secret'),
        ]);

        enable2fa($user);
        confirm2fa($user);

        post('login', [
            'email' => 'testing.2fa',
            'password' => 'secret',
        ])
            ->assertRedirect(route('two-factor.login'));
    });

    it('enables 2fa if user does not have it enabled already', function () {
        config(['features.enforce_2fa.enabled' => true]);

        $user = User::factory()->b2b()->create([
            'username' => 'testing.2fa',
            'active' => true,
            'password' => Hash::make('secret'),
        ]);

        post('login', [
            'email' => 'testing.2fa',
            'password' => 'secret',
        ])
            ->assertRedirect('two-factor-setup');

        expect($user->refresh()->isTwoFactorEnabled())->toBeTrue();
    });

    it('redirects to two factor code if 2fa is not enforced but the user has it set up', function () {
        config(['features.enforce_2fa.enabled' => false]);

        $user = User::factory()->b2b()->create([
            'username' => 'testing.2fa',
            'active' => true,
            'password' => Hash::make('secret'),
        ]);

        enable2fa($user);
        confirm2fa($user);

        post('login', [
            'email' => 'testing.2fa',
            'password' => 'secret',
        ])
            ->assertRedirect(route('two-factor.login'));
    });

    it('logs in when 2fa is not enforced and the user does not have it set up', function () {
        config(['features.enforce_2fa.enabled' => false]);

        User::factory()->b2b()->create([
            'username' => 'testing.2fa',
            'active' => true,
            'password' => Hash::make('secret'),
        ]);

        post('login', [
            'email' => 'testing.2fa',
            'password' => 'secret',
        ])
            ->assertRedirect('/');
    });

    it('fails if the user is mycrm', function () {
        config(['features.enforce_2fa.enabled' => true]);

        $user = User::factory()->b2b()->create([
            'username' => 'testing.2fa',
            'active' => true,
            'password' => Hash::make('secret'),
        ]);

        $user->defaultGroup()->associate(Group::factory()->create([
            'crm' => Crm::MyCRM,
        ]))->save();

        post('login', [
            'email' => 'testing.2fa',
            'password' => 'secret',
        ])
            ->assertSessionHasErrors([Fortify::username()]);
    });

    it('fails if the user is nodificrm', function () {
        config(['features.enforce_2fa.enabled' => true]);

        $user = User::factory()->b2b()->create([
            'username' => 'testing.2fa',
            'active' => true,
            'password' => Hash::make('secret'),
        ]);

        $user->defaultGroup()->associate(Group::factory()->create([
            'crm' => Crm::NodifiCRM,
        ]))->save();

        post('login', [
            'email' => 'testing.2fa',
            'password' => 'secret',
        ])
            ->assertSessionHasErrors([Fortify::username()]);
    });

    it('forces 2fa for customer portal users', function () {
        config(['features.enforce_2fa.enabled' => true]);

        Context::add('platform-domain', PlatformDomain::factory()->create());

        User::factory()->customer()->create([
            'username' => 'testing.2fa',
            'active' => true,
            'password' => Hash::make('secret'),
        ]);

        post('login', [
            'email' => 'testing.2fa',
            'password' => 'secret',
        ])
            ->assertRedirect('two-factor-setup');
    });

    it('identifies application name correctly for portals', function ($portal, $expected, $method) {
        config(['features.enforce_2fa.enabled' => true]);

        $user = User::factory()->{$method}()
            ->create([
                'username' => "testing.2fa.{$method}",
                'active' => true,
                'password' => Hash::make('secret'),
            ]);

        app(EnableTwoFactorAuthentication::class)->__invoke($user);

        expect(urldecode($user->twoFactorQrCodeUrl()))->toContain($expected);
    })->with([
        [Platform::CustomerPortal->value, 'TestCo Customer Portal', 'customer'],
        [Platform::IntroducerPortal->value, 'TestCo Referral Portal', 'introducer'],
        [Platform::Afx->value, 'Asset Finance Exchange', 'afx'],
        [Platform::Nodifi->value, 'Nodifi', 'nodifi'],
    ]);

    function enable2fa(User $user): void
    {
        partialMock(TwoFactorAuthenticationProvider::class, function ($mock) {
            $mock->shouldReceive('generateSecretKey')->andReturn('foo');
        });

        app(EnableTwoFactorAuthentication::class)->__invoke($user);
    }

    function confirm2fa(User $user): void
    {
        partialMock(TwoFactorAuthenticationProvider::class, function ($mock) {
            $mock->shouldReceive('verify')->andReturn(true);
        });

        app(ConfirmTwoFactor::class)->__invoke($user, 'foo');
    }
});

describe('Enforces Two-factor using Email', function () {
    function enableEmail2fa(User $user): void
    {
        $user->update([
            'two_factor_notification_code' => '123456',
            'two_factor_notification_code_expires_at' => now()->addMinutes(5),
        ]);
    }

    function confirmEmail2fa(User $user): void
    {
        app(ConfirmTwoFactor::class)->__invoke($user, '123456');
    }

    it('redirects to two factor setup for a user that uses email two-factor', function () {
        Notification::fake();
        Context::add('platform-domain', PlatformDomain::factory()->create());
        config(['features.enforce_2fa.enabled' => true]);
        Date::setTestNow('2020-01-01 00:00:00');

        $user = User::factory()
            ->customer()
            ->create([
                'username' => 'testing.2fa',
                'active' => true,
                'password' => Hash::make('secret'),
            ]);

        postJson('login', [
            'email' => 'testing.2fa',
            'password' => 'secret',
        ])
            ->assertOk()
            ->assertJson(['two_factor_setup' => true]);

        Notification::assertSentTo($user, TwoFactorCodeNotification::class, fn ($notification) => $notification->toArray()['code'] === $user->refresh()->two_factor_notification_code);

        expect(Session::get('login.id'))->toBe($user->id);

        expect(Auth::check($user))->toBeFalse();

        expect(strlen($user->two_factor_notification_code))->toBe(6);

        expect($user)
            ->two_factor_notification_code->not->toBeNull()
            ->two_factor_notification_code_expires_at->format('Y-m-d H:i:s')->toBe('2020-01-01 00:05:00');
    });

    it('redirects to two factor authentication for a user that uses email two-factor', function () {
        Notification::fake();
        Context::add('platform-domain', PlatformDomain::factory()->create());
        config(['features.enforce_2fa.enabled' => true]);
        Date::setTestNow('2020-01-01 00:00:00');

        $user = User::factory()
            ->customer()
            ->create([
                'username' => 'testing.2fa',
                'active' => true,
                'password' => Hash::make('secret'),
            ]);

        enableEmail2fa($user);
        confirmEmail2fa($user);

        postJson('login', [
            'email' => 'testing.2fa',
            'password' => 'secret',
        ])
            ->assertOk()
            ->assertJson(['two_factor' => true]);

        Notification::assertSentTo($user, TwoFactorCodeNotification::class, fn ($notification) => $notification->toArray()['code'] === $user->refresh()->two_factor_notification_code);

        expect(Session::get('login.id'))->toBe($user->id);

        expect(Auth::check($user))->toBeFalse();

        expect(strlen($user->two_factor_notification_code))->toBe(6);

        expect($user)
            ->two_factor_notification_code->not->toBeNull()
            ->two_factor_notification_code_expires_at->format('Y-m-d H:i:s')->toBe('2020-01-01 00:05:00');
    });

    it('confirms the setup of email two-factor', function () {
        Notification::fake();
        Context::add('platform-domain', PlatformDomain::factory()->create());
        config(['features.enforce_2fa.enabled' => true]);
        Date::setTestNow('2020-01-01 00:00:00');

        $user = User::factory()
            ->customer()
            ->create([
                'username' => 'testing.2fa',
                'active' => true,
                'password' => Hash::make('secret'),
            ]);

        postJson('login', [
            'email' => 'testing.2fa',
            'password' => 'secret',
        ])
            ->assertOk()
            ->assertJson(['two_factor_setup' => true]);

        Date::setTestNow('2020-01-01 00:04:59');

        postJson(route('two-factor.confirm-setup', ['group' => $user->defaultGroup]), [
            'code' => $user->refresh()->two_factor_notification_code,
        ])->assertNoContent();

        expect(Auth::check($user->refresh()))->toBeTrue();

        expect(Session::get('login.id'))->toBeNull();

        expect($user)
            ->two_factor_notification_code->toBeNull()
            ->two_factor_notification_code_expires_at->toBeNull();
    });

    it('fails to confirm the setup for expired codes', function () {
        Notification::fake();
        Context::add('platform-domain', PlatformDomain::factory()->create());
        config(['features.enforce_2fa.enabled' => true]);
        Date::setTestNow('2020-01-01 00:00:00');

        $user = User::factory()
            ->customer()
            ->create([
                'username' => 'testing.2fa',
                'active' => true,
                'password' => Hash::make('secret'),
            ]);

        postJson('login', [
            'email' => 'testing.2fa',
            'password' => 'secret',
        ])
            ->assertOk()
            ->assertJson(['two_factor_setup' => true]);

        Date::setTestNow('2020-01-01 00:05:00');

        postJson(route('two-factor.confirm-setup', ['group' => $user->defaultGroup]), [
            'code' => $user->refresh()->two_factor_notification_code,
        ])->assertUnprocessable();

        expect(Auth::check($user->refresh()))->toBeFalse();

        expect(Session::get('login.id'))->toBe($user->id);

        expect($user)
            ->two_factor_notification_code->not->toBeNull()
            ->two_factor_notification_code_expires_at->not->toBeNull();
    });

    it('fails to confirm the setup for invalid codes', function () {
        Notification::fake();
        Context::add('platform-domain', PlatformDomain::factory()->create());
        config(['features.enforce_2fa.enabled' => true]);
        Date::setTestNow('2020-01-01 00:00:00');

        $user = User::factory()
            ->customer()
            ->create([
                'username' => 'testing.2fa',
                'active' => true,
                'password' => Hash::make('secret'),
            ]);

        postJson('login', [
            'email' => 'testing.2fa',
            'password' => 'secret',
        ])
            ->assertOk()
            ->assertJson(['two_factor_setup' => true]);

        $user->update([
            'two_factor_notification_code' => '111112',
        ]);

        postJson(route('two-factor.confirm-setup', ['group' => $user->defaultGroup]), [
            'code' => '111111',
        ])->assertUnprocessable();

        expect(Auth::check($user->refresh()))->toBeFalse();

        expect(Session::get('login.id'))->toBe($user->id);

        expect($user)
            ->two_factor_notification_code->not->toBeNull()
            ->two_factor_notification_code_expires_at->not->toBeNull();
    });

    it('fails with blank code', function () {
        Notification::fake();
        Context::add('platform-domain', PlatformDomain::factory()->create());
        config(['features.enforce_2fa.enabled' => true]);
        Date::setTestNow('2020-01-01 00:00:00');

        $user = User::factory()
            ->customer()
            ->create([
                'username' => 'testing.2fa',
                'active' => true,
                'password' => Hash::make('secret'),
            ]);

        postJson('login', [
            'email' => 'testing.2fa',
            'password' => 'secret',
        ])
            ->assertOk()
            ->assertJson(['two_factor_setup' => true]);

        $user
            ->refresh()
            ->update([
                'two_factor_notification_code' => null,
            ]);

        postJson(route('two-factor.confirm-setup', ['group' => $user->defaultGroup]), [
            'code' => '111111',
        ])->assertUnprocessable();

        expect(Auth::check($user->refresh()))->toBeFalse();

        expect(Session::get('login.id'))->toBe($user->id);

        expect($user)
            ->two_factor_notification_code_expires_at->not->toBeNull();
    });

    it('fails with blank expiry', function () {
        Notification::fake();
        Context::add('platform-domain', PlatformDomain::factory()->create());
        config(['features.enforce_2fa.enabled' => true]);
        Date::setTestNow('2020-01-01 00:00:00');

        $user = User::factory()
            ->customer()
            ->create([
                'username' => 'testing.2fa',
                'active' => true,
                'password' => Hash::make('secret'),
            ]);

        postJson('login', [
            'email' => 'testing.2fa',
            'password' => 'secret',
        ])
            ->assertOk()
            ->assertJson(['two_factor_setup' => true]);

        $user
            ->refresh()
            ->update([
                'two_factor_notification_code_expires_at' => null,
            ]);

        postJson(route('two-factor.confirm-setup', ['group' => $user->defaultGroup]), [
            'code' => $user->refresh()->two_factor_notification_code,
        ])->assertUnprocessable();

        expect(Auth::check($user->refresh()))->toBeFalse();

        expect(Session::get('login.id'))->toBe($user->id);

        expect($user)
            ->two_factor_notification_code->not->toBeNull();
    });

    it('authenticates with two factor', function () {
        Notification::fake();
        Context::add('platform-domain', PlatformDomain::factory()->create());
        config(['features.enforce_2fa.enabled' => true]);
        Date::setTestNow('2020-01-01 00:00:00');

        $user = User::factory()
            ->customer()
            ->create([
                'username' => 'testing.2fa',
                'active' => true,
                'password' => Hash::make('secret'),
            ]);

        enableEmail2fa($user);
        confirmEmail2fa($user);

        postJson('login', [
            'email' => 'testing.2fa',
            'password' => 'secret',
        ])
            ->assertOk()
            ->assertJson(['two_factor' => true]);

        Date::setTestNow('2020-01-01 00:04:59');

        postJson(route('two-factor.login.store'), [
            'code' => $user->refresh()->two_factor_notification_code,
        ])->assertNoContent();

        expect(Auth::check($user->refresh()))->toBeTrue();

        expect(Session::get('login.id'))->toBeNull();

        expect($user)
            ->two_factor_notification_code->toBeNull()
            ->two_factor_notification_code_expires_at->toBeNull();
    });

    it('fails to authenticate the setup for expired codes', function () {
        Notification::fake();
        Context::add('platform-domain', PlatformDomain::factory()->create());
        config(['features.enforce_2fa.enabled' => true]);
        Date::setTestNow('2020-01-01 00:00:00');

        $user = User::factory()
            ->customer()
            ->create([
                'username' => 'testing.2fa',
                'active' => true,
                'password' => Hash::make('secret'),
            ]);

        enableEmail2fa($user);
        confirmEmail2fa($user);

        postJson('login', [
            'email' => 'testing.2fa',
            'password' => 'secret',
        ])
            ->assertOk()
            ->assertJson(['two_factor' => true]);

        Date::setTestNow('2020-01-01 00:05:00');

        postJson(route('two-factor.login.store'), [
            'code' => $user->refresh()->two_factor_notification_code,
        ])->assertUnprocessable();

        expect(Auth::check($user->refresh()))->toBeFalse();

        expect(Session::get('login.id'))->toBe($user->id);

        expect($user)
            ->two_factor_notification_code->not->toBeNull()
            ->two_factor_notification_code_expires_at->not->toBeNull();
    });

    it('fails to authenticate the setup for invalid codes', function () {
        Notification::fake();
        Context::add('platform-domain', PlatformDomain::factory()->create());
        config(['features.enforce_2fa.enabled' => true]);
        Date::setTestNow('2020-01-01 00:00:00');

        $user = User::factory()
            ->customer()
            ->create([
                'username' => 'testing.2fa',
                'active' => true,
                'password' => Hash::make('secret'),
            ]);

        enableEmail2fa($user);
        confirmEmail2fa($user);

        postJson('login', [
            'email' => 'testing.2fa',
            'password' => 'secret',
        ])
            ->assertOk()
            ->assertJson(['two_factor' => true]);

        $user->update([
            'two_factor_notification_code' => '111112',
        ]);

        postJson(route('two-factor.login.store'), [
            'code' => '111111',
        ])->assertUnprocessable();

        expect(Auth::check($user->refresh()))->toBeFalse();

        expect(Session::get('login.id'))->toBe($user->id);

        expect($user)
            ->two_factor_notification_code->not->toBeNull()
            ->two_factor_notification_code_expires_at->not->toBeNull();
    });

    it('fails to authenticate with blank code', function () {
        Notification::fake();
        Context::add('platform-domain', PlatformDomain::factory()->create());
        config(['features.enforce_2fa.enabled' => true]);
        Date::setTestNow('2020-01-01 00:00:00');

        $user = User::factory()
            ->customer()
            ->create([
                'username' => 'testing.2fa',
                'active' => true,
                'password' => Hash::make('secret'),
            ]);

        enableEmail2fa($user);
        confirmEmail2fa($user);

        postJson('login', [
            'email' => 'testing.2fa',
            'password' => 'secret',
        ])
            ->assertOk()
            ->assertJson(['two_factor' => true]);

        $user
            ->refresh()
            ->update([
                'two_factor_notification_code' => null,
            ]);

        postJson(route('two-factor.login.store'), [
            'code' => '111111',
        ])->assertUnprocessable();

        expect(Auth::check($user->refresh()))->toBeFalse();

        expect(Session::get('login.id'))->toBe($user->id);

        expect($user)
            ->two_factor_notification_code_expires_at->not->toBeNull();
    });

    it('fails to authenticate with blank expiry', function () {
        Notification::fake();
        Context::add('platform-domain', PlatformDomain::factory()->create());
        config(['features.enforce_2fa.enabled' => true]);
        Date::setTestNow('2020-01-01 00:00:00');

        $user = User::factory()
            ->customer()
            ->create([
                'username' => 'testing.2fa',
                'active' => true,
                'password' => Hash::make('secret'),
            ]);

        enableEmail2fa($user);
        confirmEmail2fa($user);

        postJson('login', [
            'email' => 'testing.2fa',
            'password' => 'secret',
        ])
            ->assertOk()
            ->assertJson(['two_factor' => true]);

        $user
            ->refresh()
            ->update([
                'two_factor_notification_code_expires_at' => null,
            ]);

        postJson(route('two-factor.login.store'), [
            'code' => $user->refresh()->two_factor_notification_code,
        ])->assertUnprocessable();

        expect(Auth::check($user->refresh()))->toBeFalse();

        expect(Session::get('login.id'))->toBe($user->id);

        expect($user)
            ->two_factor_notification_code->not->toBeNull();
    });
});
