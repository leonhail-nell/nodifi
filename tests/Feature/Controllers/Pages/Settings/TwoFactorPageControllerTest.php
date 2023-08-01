<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers\Pages\Settings;

use Inertia\Testing\AssertableInertia;
use Laravel\Fortify\Contracts\TwoFactorAuthenticationProvider;
use Tests\TenantedTestCase;

/**
 * @group UserSettings
 */
class TwoFactorPageControllerTest extends TenantedTestCase
{
    /** @test */
    public function it_returns_ok_response()
    {
        $this
            ->actingAs($this->resolveActor('admin'))
            ->get(route('inertia.settings.user.two-factor-authentication.index'))
            ->assertOk();
    }

    /** @test */
    public function it_returns_qrcode_on_initial_load()
    {
        $this->actingAs($this->resolveActor('admin'))
            ->get(route('inertia.settings.user.two-factor-authentication.index'))
            ->assertInertia(
                fn (AssertableInertia $page) => $page
                    ->component('Settings/TwoFactorSettingsPage')
                    ->has('qrCode')
            );
    }

    /** @test */
    public function it_returns_recovery_codes_on_initial_load()
    {
        $this->actingAs($this->resolveActor('admin'))
            ->get(route('inertia.settings.user.two-factor-authentication.index'))
            ->assertInertia(
                fn (AssertableInertia $page) => $page
                    ->component('Settings/TwoFactorSettingsPage')
                    ->has('recoveryCodes')
            );
    }

    /** @test */
    public function it_enables_two_factor_auth_and_redirects()
    {
        $user = $this->resolveActor('admin');

        $this->actingAs($user)
            ->get(route('inertia.settings.user.two-factor-authentication.index'));

        $this->assertNotNull($user->two_factor_secret);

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

        $this->assertTrue((bool) $user->two_factor_confirmed);
    }

    /** @test */
    public function if_disables_two_factor_authentication()
    {
        $user = $this->resolveActor('admin');

        $this->actingAs($user)
            ->get(route('inertia.settings.user.two-factor-authentication.index'));

        $this->assertNotNull($user->two_factor_secret);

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

        $this->assertFalse((bool) $user->two_factor_confirmed);
    }

    /** @test */
    public function it_fails_with_message_when_using_incorrect_code()
    {
        $user = $this->resolveActor('admin');

        $this->actingAs($user)
            ->get(route('inertia.settings.user.two-factor-authentication.index'));

        $this->assertNotNull($user->two_factor_secret);

        $this->partialMock(TwoFactorAuthenticationProvider::class, function ($mock) {
            $mock->shouldReceive('verify')->andReturn(false);
        });

        $this->actingAs($user)
            ->post(route('inertia.settings.user.two-factor-authentication.store'), ['code' => 'invalid_code'])
            ->assertSessionHasErrors([
                'code' => 'The provided two factor authentication code was invalid.',
            ]);

        $this->assertFalse((bool) $user->two_factor_confirmed);
    }

    /** @test */
    public function it_fails_when_no_code_is_supplied()
    {
        $user = $this->resolveActor('admin');

        $this->actingAs($user)
            ->get(route('inertia.settings.user.two-factor-authentication.index'));

        $this->assertNotNull($user->two_factor_secret);

        $this->partialMock(TwoFactorAuthenticationProvider::class, function ($mock) {
            $mock->shouldReceive('verify')->andReturn(false);
        });

        $this->actingAs($user)
            ->post(route('inertia.settings.user.two-factor-authentication.store'), ['code' => ''])
            ->assertSessionHasErrors([
                'code' => 'The provided two factor authentication code was invalid.',
            ]);

        $this->assertFalse((bool) $user->two_factor_confirmed);
    }
}
