<?php

declare(strict_types=1);

use App\Http\Controllers\Auth\ProviderLoginController;
use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\EventLog;
use App\User;
use Illuminate\Support\Facades\Event;
use Laravel\Passport\Events\AccessTokenCreated;
use Laravel\Socialite\Facades\Socialite;
use Mockery as m;
use Tests\TenantedTestCase;

use function Pest\Laravel\get;

uses(TenantedTestCase::class);

it('only allows valid sso providers', function (): void {
    $this
        ->get(route('sso-login', 'definitelynotreal'))
        ->assertStatus(500);

    $this
        ->get(route('sso-callback', 'stillnotreal'))
        ->assertStatus(500);
});

it('handles known but unconfigured providers', function (): void {
    config(['services.okta' => null]);

    $this
        ->get(route('sso-login', 'okta'))
        ->assertStatus(500);
});

it('works for valid sso providers for redirect', function (string $provider): void {
    $this
        ->get(route('sso-login', $provider))
        ->assertRedirect();

    $this->assertSame(route('sso-callback', $provider), config("services.{$provider}.redirect"));
})->with('validProvidersProvider');

it('works with okta for callback', function (): void {
    $user = User::factory()->active()->create();

    /** @var \Mockery\MockInterface $socialiteUser */
    $socialiteUser = m::mock('Laravel\Socialite\Two\User');
    $socialiteUser->shouldReceive('getEmail')->andReturn($user->email);

    Socialite::shouldReceive('driver->user')->andReturn($socialiteUser);

    $this
        ->get(route('sso-callback', 'okta'))
        ->assertRedirectContains(getNodifiCloudUrl('/login/okta/redirect', ['access_token' => '']));
});

it('handles missing local user', function (): void {
    /** @var \Mockery\MockInterface $socialiteUser */
    $socialiteUser = m::mock('Laravel\Socialite\Two\User');
    $socialiteUser->shouldReceive('getEmail')->andReturn('missing@user.com');

    Socialite::shouldReceive('driver->user')->andReturn($socialiteUser);

    $this
        ->get(route('sso-callback', 'okta'))
        ->assertRedirectContains(getNodifiCloudUrl('/error', ['type' => 'user_not_configured']));
});

it('handles inactive local user', function (): void {
    $user = User::factory()->inactive()->create();

    /** @var \Mockery\MockInterface $socialiteUser */
    $socialiteUser = m::mock('Laravel\Socialite\Two\User');
    $socialiteUser->shouldReceive('getEmail')->andReturn($user->email);

    Socialite::shouldReceive('driver->user')->andReturn($socialiteUser);

    $this
        ->get(route('sso-callback', 'okta'))
        ->assertRedirectContains(getNodifiCloudUrl('/error', ['type' => 'user_not_configured']));
});

it('handles inactive/non-provisioned local user when authenticating from MyCRM embedded', function (): void {
    $user = User::factory()->inactive()->create();

    /** @var \Mockery\MockInterface $socialiteUser */
    $socialiteUser = m::mock('Laravel\Socialite\Two\User');
    $socialiteUser->shouldReceive('getEmail')->andReturn($user->email);

    Socialite::shouldReceive('driver->user')->andReturn($socialiteUser);

    redirect()->setIntendedUrl('http://nodifi-portal.test/home?embed=mycrm');

    $this
        ->get(route('sso-callback', 'okta'))
        ->assertUnauthorized();
});

it('should fire access token created event when logging in with okta', function (): void {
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
});

it('should have event log when logging in with okta', function (): void {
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
});

it('redirects to intended url when provided', function (): void {
    $user = User::factory()->active()->create();

    /** @var \Mockery\MockInterface $socialiteUser */
    $socialiteUser = m::mock('Laravel\Socialite\Two\User');
    $socialiteUser->shouldReceive('getEmail')->andReturn($user->email);

    Socialite::shouldReceive('driver->user')->andReturn($socialiteUser);

    redirect()->setIntendedUrl('http://nodifi-portal.test/home');

    get(route('sso-callback', 'okta'))
        ->assertRedirectContains('http://nodifi-portal.test/home')
        ->assertSessionHas([ProviderLoginController::HAS_COMPLETED_OAUTH_FLAG => true]);
});

it('throws auth exception when redirect url provided on failure', function (): void {
    $user = User::factory()->inactive()->create();

    /** @var \Mockery\MockInterface $socialiteUser */
    $socialiteUser = m::mock('Laravel\Socialite\Two\User');
    $socialiteUser->shouldReceive('getEmail')->andReturn($user->email);

    Socialite::shouldReceive('driver->user')->andReturn($socialiteUser);

    redirect()->setIntendedUrl('http://nodifi-portal.test/home');

    $this
        ->get(route('sso-callback', 'okta'))
        ->assertUnauthorized();
});

dataset('validProvidersProvider', function () {
    return [
        'okta' => ['okta'],
    ];
});
