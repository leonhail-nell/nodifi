<?php

declare(strict_types=1);

namespace Tests\Unit\Auth;

use App\Auth\MyCrmGuard;
use App\User;
use Firebase\JWT\JWT;
use Illuminate\Support\Facades\Route;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

beforeEach(function () {
    $this->token = 'eyJraWQiOiJ1ZG1ybmpINFU3RzZlSUdKeUxBdUNZTmVIMWtpWXFZcU4tb09FWEtpWXhFIiwiYWxnIjoiUlMyNTYifQ.eyJ2ZXIiOjEsImp0aSI6IkFULjZiZWV5U2VST3VGcENma1pyVzVfYzV0aF8tU2JBeUJKRE9WUWh3WGlmQW8iLCJpc3MiOiJodHRwczovL3NpdC1hdXRoLm15Y3JtLmZpbmFuY2Uvb2F1dGgyL2F1c3FpN2ppeDdBYXpvVU05MGg3IiwiYXVkIjoiYXBpOi8vc2l0Lm15Y3JtIiwic3ViIjoiRkFTVFRlc3RCcm9rZXJAZ21haWwuY29tIiwiaWF0IjoxNzA0MTY4Nzk2LCJleHAiOjE3MDQxNzIzOTYsImNpZCI6IjBvYW82bTAyaWZlMUx4Y09wMGg3IiwidWlkIjoiMDB1MTFldWY4MWloRThMSFAwaDgiLCJzY3AiOlsib3BlbmlkIiwiZW1haWwiLCJwcm9maWxlIl0sImF1dGhfdGltZSI6MTcwNDE2ODc5NCwiZmFtaWx5SWQiOjMyNDMyNzksImdyb3VwcyI6WyJTSVQuQWR2aXNlciIsIkV2ZXJ5b25lIl19.IubH0rkafS4DLgMEs9bYFCwVv59HIs8DQ2DevxUhw6Y4wMppV9Nz1vkP2DABd3YAnaiobZCOoXGFNtiGcTPKYPewQGlBOwtzJGUy_jR5oXyvYDS0lkyrnriPMFgIEYSkr4psGRjGfjKO3SVfmloruVnZyJXLzoEpp8ZioobLEEzckW0kcFOo_1-d3s1nUuEBbcHTnrrVC9ngrb8DVbLJgTjezUrxl7s4lS639xQ0Vz3WIpoGhfgTTRfA7pai-ozWkZRHk3yfhhSHNsAJAFYFe-_Ouvt8vjLpd7XA6_Sl_jduk-UL9sizHOQs4XPABUrq87tEr5t3MSH2emvgIw8RXg';
    $this->tokenIssued = 1704168796;
    $this->tokenExpires = 1704172396;
});

it('validates mycrm tokens', function () {
    JWT::$timestamp = rand($this->tokenIssued, $this->tokenExpires);

    $user = User::factory()->active()->create([
        'email' => 'FASTTestBroker@gmail.com',
    ]);

    $guard = new MyCrmGuard($this->token);

    $this->assertSame($user->email, $guard->user()->email);

});

it('rejects inactive users with valid tokens', function () {
    JWT::$timestamp = rand($this->tokenIssued, $this->tokenExpires);

    User::factory()->create([
        'email' => 'FASTTestBroker@gmail.com',
    ]);

    $guard = new MyCrmGuard($this->token);

    $this->assertNull($guard->user());
});

it('rejects expired tokens', function () {
    JWT::$timestamp = strtotime('2025-01-01');

    User::factory()->active()->create([
        'email' => 'FASTTestBroker@gmail.com',
    ]);

    $guard = new MyCrmGuard($this->token);

    $this->assertNull($guard->user());
});

it('returns null if user does not exist', function () {
    JWT::$timestamp = rand($this->tokenIssued, $this->tokenExpires);

    User::factory()->create([
        'email' => 'missinguser@lmg.broker',
    ]);

    $guard = new MyCrmGuard($this->token);

    $this->assertNull($guard->user());
});

it('denies a request with no token', function () {
    Route::get('/test-request-identification', fn () => 'response')->middleware('auth:mycrm');

    $this->getJson('/test-request-identification')->assertUnauthorized();
});

it('denies a request with an expired token', function () {
    JWT::$timestamp = null;

    Route::get('/test-request-identification', fn () => 'response')->middleware('auth:mycrm');

    $this->getJson('/test-request-identification', [
        'Authorization' => "Bearer {$this->token}",
    ])->assertUnauthorized();
});

it('allows an unexpired token', function () {
    JWT::$timestamp = rand($this->tokenIssued, $this->tokenExpires);

    User::factory()->active()->create([
        'email' => 'FASTTestBroker@gmail.com',
    ]);

    Route::get('/test-request-identification', fn () => 'response')->middleware('auth:mycrm');

    $this->getJson('/test-request-identification', [
        'Authorization' => "Bearer {$this->token}",
    ])->assertOk();
});
