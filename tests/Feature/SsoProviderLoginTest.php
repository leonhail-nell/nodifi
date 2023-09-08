<?php

namespace Tests\Feature;

use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\EventLog;
use App\User;
use Illuminate\Support\Facades\Event;
use Laravel\Passport\Events\AccessTokenCreated;
use Laravel\Socialite\Facades\Socialite;
use Mockery as m;
use Tests\TenantedTestCase;

class SsoProviderLoginTest extends TenantedTestCase
{
    /** @test */
    public function it_only_allows_valid_sso_providers(): void
    {
        $this
            ->get(route('sso-login', 'definitelynotreal'))
            ->assertStatus(500);

        $this
            ->get(route('sso-callback', 'stillnotreal'))
            ->assertStatus(500);
    }

    /** @test */
    public function it_handles_known_but_unconfigured_providers(): void
    {
        config(['services.okta' => null]);

        $this
            ->get(route('sso-login', 'okta'))
            ->assertStatus(500);
    }

    /**
     * @test
     *
     * @dataProvider validProvidersProvider
     */
    public function it_works_for_valid_sso_providers_for_redirect(string $provider): void
    {
        $this
            ->get(route('sso-login', $provider))
            ->assertRedirect();

        $this->assertSame(route('sso-callback', $provider), config("services.{$provider}.redirect"));
    }

    /** @test */
    public function it_works_with_okta_for_callback(): void
    {
        $user = User::factory()->active()->create();

        /** @var \Mockery\MockInterface $socialiteUser */
        $socialiteUser = m::mock('Laravel\Socialite\Two\User');
        $socialiteUser->shouldReceive('getEmail')->andReturn($user->email);

        Socialite::shouldReceive('driver->user')->andReturn($socialiteUser);

        $this
            ->get(route('sso-callback', 'okta'))
            ->assertRedirectContains(getNodifiCloudUrl('/login/okta/redirect', ['access_token' => '']));
    }

    /** @test */
    public function it_handles_missing_local_user(): void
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
    public function it_handles_inactive_local_user(): void
    {
        $user = User::factory()->inactive()->create();

        /** @var \Mockery\MockInterface $socialiteUser */
        $socialiteUser = m::mock('Laravel\Socialite\Two\User');
        $socialiteUser->shouldReceive('getEmail')->andReturn($user->email);

        Socialite::shouldReceive('driver->user')->andReturn($socialiteUser);

        $this
            ->get(route('sso-callback', 'okta'))
            ->assertRedirectContains(getNodifiCloudUrl('/error', ['type' => 'user_not_configured']));
    }

    /** @test */
    public function it_should_fire_access_token_created_event_when_logging_in_with_okta(): void
    {
        Event::fake();

        $user = User::factory()->active()->create();

        /** @var \Mockery\MockInterface $socialiteUser */
        $socialiteUser = m::mock('Laravel\Socialite\Two\User');
        $socialiteUser->shouldReceive('getEmail')->andReturn($user->email);

        Socialite::shouldReceive('driver->user')->andReturn($socialiteUser);

        $this
            ->get(route('sso-callback', 'okta'))
            ->assertRedirectContains(getNodifiCloudUrl('/login/okta/redirect', ['access_token' => '']));

        Event::assertDispatched(AccessTokenCreated::class);
    }

    /** @test */
    public function it_should_have_event_log_when_logging_in_with_okta(): void
    {
        $user = User::factory()->active()->create();

        /** @var \Mockery\MockInterface $socialiteUser */
        $socialiteUser = m::mock('Laravel\Socialite\Two\User');
        $socialiteUser->shouldReceive('getEmail')->andReturn($user->email);

        Socialite::shouldReceive('driver->user')->andReturn($socialiteUser);

        $event = Resources::getClass('events')::where('name', 'users.loggedIn')->first();

        $this
            ->get(route('sso-callback', 'okta'))
            ->assertRedirectContains(getNodifiCloudUrl('/login/okta/redirect', ['access_token' => '']));

        $this->assertTrue(EventLog::where([
            'user_id' => $user->getKey(),
            'event_id' => $event->id,
        ])->exists());
    }

    /**
     * @test
     */
    public function it_redirects_to_intended_url_when_provided(): void
    {
        $user = User::factory()->active()->create();

        /** @var \Mockery\MockInterface $socialiteUser */
        $socialiteUser = m::mock('Laravel\Socialite\Two\User');
        $socialiteUser->shouldReceive('getEmail')->andReturn($user->email);

        Socialite::shouldReceive('driver->user')->andReturn($socialiteUser);

        redirect()->setIntendedUrl(route('inertia.home'));

        $this
            ->get(route('sso-callback', 'okta'))
            ->assertRedirectContains(route('inertia.home'));
    }

    /**
     * @test
     */
    public function it_throws_auth_exception_when_redirect_url_provided_on_failure(): void
    {
        $user = User::factory()->inactive()->create();

        /** @var \Mockery\MockInterface $socialiteUser */
        $socialiteUser = m::mock('Laravel\Socialite\Two\User');
        $socialiteUser->shouldReceive('getEmail')->andReturn($user->email);

        Socialite::shouldReceive('driver->user')->andReturn($socialiteUser);

        redirect()->setIntendedUrl(route('inertia.home'));

        $this
            ->get(route('sso-callback', 'okta'))
            ->assertUnauthorized();
    }

    public function validProvidersProvider(): array
    {
        return [
            'okta' => ['okta'],
        ];
    }
}
