<?php

declare(strict_types=1);

use Inertia\Testing\AssertableInertia;
use Laravel\Fortify\Contracts\TwoFactorAuthenticationProvider;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('GroupSettings');

it('returns ok response', function () {
    $this
        ->actingAs($this->resolveActor('admin'))
        ->get(route('inertia.settings.user.two-factor-authentication.index'))
        ->assertOk();
});

it('returns qrcode on initial load', function () {
    $this->actingAs($this->resolveActor('admin'))
        ->get(route('inertia.settings.user.two-factor-authentication.index'))
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->component('Settings/TwoFactorSettingsPage')
                ->has('qrCode')
        );
});

it('returns recovery codes on initial load', function () {
    $this->actingAs($this->resolveActor('admin'))
        ->get(route('inertia.settings.user.two-factor-authentication.index'))
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->component('Settings/TwoFactorSettingsPage')
                ->has('recoveryCodes')
        );
});

it('enables two factor auth and redirects', function () {
    $user = $this->resolveActor('admin');

    $this->actingAs($user)
        ->get(route('inertia.settings.user.two-factor-authentication.index'));

    expect($user->two_factor_secret)->not->toBeNull();

    $this->partialMock(TwoFactorAuthenticationProvider::class, function ($mock) {
        $mock->shouldReceive('verify')->andReturn(true);
    });

    $this->actingAs($user)
        ->from(route('inertia.settings.user.two-factor-authentication.index'))
        ->followingRedirects()
        ->post(route('inertia.settings.user.two-factor-authentication.store'), ['code' => '123123'])
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->component('Settings/UserSettingsPage')
                ->where('notification.type', 'success')
        );

    expect((bool) $user->two_factor_confirmed)->toBeTrue();
});

test('if disables two factor authentication', function () {
    $user = $this->resolveActor('admin');

    $this->actingAs($user)
        ->get(route('inertia.settings.user.two-factor-authentication.index'));

    expect($user->two_factor_secret)->not->toBeNull();

    $this->partialMock(TwoFactorAuthenticationProvider::class, function ($mock) {
        $mock->shouldReceive('verify')->andReturn(true);
    });

    $this->actingAs($user)
        ->from(route('inertia.settings.user.two-factor-authentication.index'))
        ->followingRedirects()
        ->post(route('inertia.settings.user.two-factor-authentication.store'), ['code' => '123123'])
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->component('Settings/UserSettingsPage')
                ->where('notification.type', 'success')
        );

    $this->actingAs($user)
        ->from(route('inertia.settings.user'))
        ->followingRedirects()
        ->delete(route('inertia.settings.user.two-factor-authentication.delete'))
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->component('Settings/UserSettingsPage')
                ->where('notification.type', 'success')
        );

    expect((bool) $user->two_factor_confirmed)->toBeFalse();
});

it('fails with message when using incorrect code', function () {
    $user = $this->resolveActor('admin');

    $this->actingAs($user)
        ->get(route('inertia.settings.user.two-factor-authentication.index'));

    expect($user->two_factor_secret)->not->toBeNull();

    $this->partialMock(TwoFactorAuthenticationProvider::class, function ($mock) {
        $mock->shouldReceive('verify')->andReturn(false);
    });

    $this->actingAs($user)
        ->post(route('inertia.settings.user.two-factor-authentication.store'), ['code' => 'invalid_code'])
        ->assertSessionHasErrors([
            'code' => 'The provided two factor authentication code was invalid.',
        ]);

    expect((bool) $user->two_factor_confirmed)->toBeFalse();
});

it('fails when no code is supplied', function () {
    $user = $this->resolveActor('admin');

    $this->actingAs($user)
        ->get(route('inertia.settings.user.two-factor-authentication.index'));

    expect($user->two_factor_secret)->not->toBeNull();

    $this->partialMock(TwoFactorAuthenticationProvider::class, function ($mock) {
        $mock->shouldReceive('verify')->andReturn(false);
    });

    $this->actingAs($user)
        ->post(route('inertia.settings.user.two-factor-authentication.store'), ['code' => ''])
        ->assertSessionHasErrors([
            'code' => 'The provided two factor authentication code was invalid.',
        ]);

    expect((bool) $user->two_factor_confirmed)->toBeFalse();
});

it('renders the correct page for afx', function () {
    config(['app.afx_domains' => ['nodifi.testing.localhost']]);

    $this->actingAs($this->resolveActor('admin'))
        ->get(route('inertia.settings.user.two-factor-authentication.index'))
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->component('Afx/Settings/TwoFactorSettingsPage')
                ->has('qrCode')
        );
});
