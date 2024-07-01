<?php

declare(strict_types=1);

namespace Tests\Unit\Auth;

use App\Auth\MyCrmGuard;
use App\User;
use Firebase\JWT\JWT;
use GuzzleHttp\Psr7\Response;
use Illuminate\Support\Facades\Route;
use Tests\Concerns\MocksGuzzle;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class, MocksGuzzle::class);

beforeEach(function () {
    test()->travelTo('2024-07-01 14:02:00');

    $this->token = 'eyJraWQiOiI0WFFwOGVMczdPRWZfUUstM1lfYV9NR3B1VGhIUWxtaTJiYWVhSHVGUzRJIiwiYWxnIjoiUlMyNTYifQ.eyJ2ZXIiOjEsImp0aSI6IkFULlhpd2lhWTBRdmRONWlDRFpvZVI5U1BNUGxoZU05TkozZDJ4SWRzTnVaNEUiLCJpc3MiOiJodHRwczovL3NpdC1hdXRoLm15Y3JtLmZpbmFuY2Uvb2F1dGgyL2F1c3FpN2ppeDdBYXpvVU05MGg3IiwiYXVkIjoiYXBpOi8vc2l0Lm15Y3JtIiwic3ViIjoiRkFTVFRlc3RCcm9rZXJAZ21haWwuY29tIiwiaWF0IjoxNzE5ODA4MDc1LCJleHAiOjE3MTk4MTE2NzUsImNpZCI6IjBvYW82bTAyaWZlMUx4Y09wMGg3IiwidWlkIjoiMDB1MTFldWY4MWloRThMSFAwaDgiLCJzY3AiOlsib3BlbmlkIiwicHJvZmlsZSIsImVtYWlsIl0sImF1dGhfdGltZSI6MTcxOTgwODA3MiwiZmFtaWx5SWQiOjMyNDMyNzksImdyb3VwcyI6WyJTSVQuQWR2aXNlciIsIkV2ZXJ5b25lIl19.SVskPyA-Wj6XZZsg9OrWc68pnhaIcHsmEVCuxsPNNWbIZsdalp13b0RznhR8gJ8oBvgBIbIcOGnN9On9O-ODiNHKcLddcy9P1aURvl2kVWsbiarTPfYNO3k2r2DTsWUqCqIuXSR98z489XzYKfbWo47EtLS9i0Jre3yb6EB0Njsi2Xn0YfzsiktFZwWB6XhKk1nW7SkJT2TCJuU20HbzfZMpSmTkd5MWlGymAJQoGzk-JulZNVgnY1pl9QeE7eARWm9QEKVOo8CxJiojlWDO2xgUZSieP9R_QNaIhzgHZrt39ETPhXc1zKppdLWQEyBo5Rnkj3KJiEdcbg2Dt2yXBw';
    $this->tokenIssued = 1719808075;
    $this->tokenExpires = 1719811675;

    $this->mockGuzzle([
        new Response(body: json_encode([
            'keys' => [[
                'kty' => 'RSA',
                'alg' => 'RS256',
                'kid' => '4XQp8eLs7OEf_QK-3Y_a_MGpuThHQlmi2baeaHuFS4I',
                'use' => 'sig',
                'e' => 'AQAB',
                'n' => '0KUTF4Upgnr6Z-8GbVEiBGVSyv9Zm_6KQZCaTZCDwfgigMu6kaXoc0R7eqTz88gwNv4_C4RSZzwgnR5a5ZqzxJPcPvuVCW5SNTWYDulSkGGHCxIEQDfyqAAXTBjWRvDvp3h6cc32MPgkCylyIyGBgkiiCb9tN5MIR2Tq4TJ4ASDY4ouf3ST-ddmoJNKkIC06TsDA3T0zqW8C0Yw4mq6Zeo6LCgf7ED5isJ12RIFp2dOWTBFWY1n4Pud2zZiGUwMD5tXYkHXY4XeUzt1IXlbyhAcZc8cs5lwzKBot5GL1PCGZknDTy4Ja6CmVEa9cXOQJTNvN_26ovMw4RQCyCn8FhQ',
            ]],
        ])),
    ]);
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
