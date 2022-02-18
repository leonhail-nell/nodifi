<?php

namespace Tests\Feature;

use App\Http\Helpers\Tests\FactoryHelpers;
use Laravel\Socialite\Facades\Socialite;
use Mockery as m;
use Tests\TenantedTestCase;

class SsoProviderLoginTest extends TenantedTestCase
{
    /** @test */
    public function it_only_allows_valid_sso_providers()
    {
        $this
            ->get(route('sso-login', 'definitelynotreal'))
            ->assertStatus(500);

        $this
            ->get(route('sso-callback', 'stillnotreal'))
            ->assertStatus(500);
    }

    /** @test */
    public function it_handles_known_but_unconfigured_providers()
    {
        config(['services.okta' => null]);

        $this
            ->get(route('sso-login', 'okta'))
            ->assertStatus(500);
    }

    /**
     * @test
     * @dataProvider validProvidersProvider
     */
    public function it_works_for_valid_sso_providers_for_redirect(string $provider)
    {
        $this
            ->get(route('sso-login', $provider))
            ->assertRedirect();

        $this->assertSame(route('sso-callback', $provider), config("services.{$provider}.redirect"));
    }

    /** @test */
    public function it_works_with_okta_for_callback()
    {
        $user = FactoryHelpers::factory('users')->state('active')->create();

        /** @var \Mockery\MockInterface $socialiteUser */
        $socialiteUser = m::mock('Laravel\Socialite\Two\User');
        $socialiteUser->shouldReceive('getEmail')->andReturn($user->email);

        Socialite::shouldReceive('driver->user')->andReturn($socialiteUser);

        $this
            ->get(route('sso-callback', 'okta'))
            ->assertRedirectContains(getNodifiCloudUrl('/login/okta/redirect', ['access_token' => '']));
    }

    /** @test */
    public function it_handles_missing_local_user()
    {
        /** @var \Mockery\MockInterface $socialiteUser */
        $socialiteUser = m::mock('Laravel\Socialite\Two\User');
        $socialiteUser->shouldReceive('getEmail')->andReturn('missing@user.com');

        Socialite::shouldReceive('driver->user')->andReturn($socialiteUser);

        $this
            ->get(route('sso-callback', 'okta'))
            ->assertRedirectContains(getNodifiCloudUrl('/error', ['type' => 'user_not_configured']));
    }

    /** @test */
    public function it_handles_inactive_local_user()
    {
        $user = FactoryHelpers::factory('users')->state('inactive')->create();

        /** @var \Mockery\MockInterface $socialiteUser */
        $socialiteUser = m::mock('Laravel\Socialite\Two\User');
        $socialiteUser->shouldReceive('getEmail')->andReturn($user->email);

        Socialite::shouldReceive('driver->user')->andReturn($socialiteUser);

        $this
            ->get(route('sso-callback', 'okta'))
            ->assertRedirectContains(getNodifiCloudUrl('/error', ['type' => 'user_not_configured']));
    }

    public function validProvidersProvider(): array
    {
        return [
            'okta' => ['okta'],
        ];
    }
}
