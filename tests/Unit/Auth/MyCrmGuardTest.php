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
    $this->token = 'eyJraWQiOiJWcDcxY0VnUmRKaEp1TzFBaTFhMnhpbU11SEpQb3FmVzc0T0s4MXZYa1JZIiwiYWxnIjoiUlMyNTYifQ.eyJ2ZXIiOjEsImp0aSI6IkFULlo5czUwclBucTVWWE1OUjhRV0lENkFkbjF4UkQwRUtramtQZGFIZ3hIWUEiLCJpc3MiOiJodHRwczovL3NpdC1hdXRoLm15Y3JtLmZpbmFuY2Uvb2F1dGgyL2F1c3FpN2ppeDdBYXpvVU05MGg3IiwiYXVkIjoiYXBpOi8vc2l0Lm15Y3JtIiwic3ViIjoiRkFTVFRlc3RCcm9rZXJAZ21haWwuY29tIiwiaWF0IjoxNzEyMDEyNDIzLCJleHAiOjE3MTIwMTYwMjMsImNpZCI6IjBvYW82bTAyaWZlMUx4Y09wMGg3IiwidWlkIjoiMDB1MTFldWY4MWloRThMSFAwaDgiLCJzY3AiOlsicHJvZmlsZSIsIm9wZW5pZCIsImVtYWlsIl0sImF1dGhfdGltZSI6MTcxMjAxMjQyMCwiZmFtaWx5SWQiOjMyNDMyNzksImdyb3VwcyI6WyJTSVQuQWR2aXNlciIsIkV2ZXJ5b25lIl19.l2M7oUa5RRM6iXruHS1sxpNZO4A1b8FLVjiY-uEwnUINFDNH-ZoXe5gJyfurokY4V1RWCAr8AG60WtD-5DqimCrmfQyXDe1Xd222zgTNz_8G8X4uJqMNf3efa8JRSjfDOMbm2UE13uEqsaSIW40jIDQHkWL9_MGx3ToEQmUT1Zr34L9WyJfnvLEq12CCWG0MFs4IiZYBG8yExVSjNWD80Y4rDVFn7VuClQH7xfT9zqGO-lupD0x5m-wnD1KWaK_3qlhMKrEYlzUS-y8FP7H1Y7-HteWSos40MwMb1xnD6d2uHeaIiZfD345Mto8Nmv6RJHYY87EmDva4ng6poiQpzg';
    $this->tokenIssued = 1712012423;
    $this->tokenExpires = 1712016023;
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
