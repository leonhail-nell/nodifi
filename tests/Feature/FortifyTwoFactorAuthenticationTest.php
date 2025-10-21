<?php

declare(strict_types=1);

use App\Actions\Fortify\ConfirmTwoFactor;
use App\Enums\Crm;
use App\Enums\Platform;
use App\Models\Application\Group;
use App\User;
use Illuminate\Support\Facades\Hash;
use Laravel\Fortify\Actions\EnableTwoFactorAuthentication;
use Laravel\Fortify\Contracts\TwoFactorAuthenticationProvider;
use Laravel\Fortify\Fortify;
use Tests\TenantedTestCase;

use function Pest\Laravel\partialMock;
use function Pest\Laravel\post;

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
