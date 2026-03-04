<?php

declare(strict_types=1);

use App\Http\Middleware\HandleCors;
use App\Models\Application\PlatformDomain;
use Illuminate\Support\Facades\Route;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Middleware');

it('has allow all headers on excepted routes', function () {
    Route::get('/test-route', fn () => 'All good!')
        ->middleware(HandleCors::class);

    config(['cors.excepted_routes' => ['/test-route']]);
    config(['cors.allowed_origins' => ['https://example.com/']]);

    $this->get('/test-route', [
        'Origin' => 'https://this-could-be-anything.com/',
    ])
        ->assertOk()
        ->assertContent('All good!')
        ->assertHeader('Access-Control-Allow-Origin', 'https://this-could-be-anything.com/')
        ->assertHeader('Access-Control-Allow-Methods', 'PATCH, GET, POST, PUT, OPTIONS, DELETE')
        ->assertHeader('Access-Control-Allow-Headers', '*,Authorization');
});

it('has allow origin headers on non excepted routes', function () {
    Route::get('/test-route', fn () => 'All good!')
        ->middleware(HandleCors::class);

    config(['cors.excepted_routes' => ['/not-this-route']]);
    config(['cors.allowed_origins' => ['http://localhost/']]);

    $this->get('/test-route', [
        'Origin' => 'http://localhost/',
    ])
        ->assertOk()
        ->assertContent('All good!')
        ->assertHeader('Access-Control-Allow-Origin', 'http://localhost/')
        ->assertHeaderMissing('Access-Control-Allow-Methods')
        ->assertHeaderMissing('Access-Control-Allow-Headers');
});

it('does not return cors headers if the origin is not in platform domains or cors config', function () {
    config(['cors.allowed_origins' => [
        'a.domain.com',
        'b.domain.com',
    ]]);

    Route::get('/test-route', fn () => 'All good!')
        ->middleware(HandleCors::class);

    PlatformDomain::factory()->create(['domain' => 'a.domain.com']);
    PlatformDomain::factory()->create(['domain' => 'b.domain.com']);
    PlatformDomain::factory()->create(['domain' => 'domain.com']);

    $this->get('/test-route', [
        'Origin' => 'https://c.domain.com/',
    ])
        ->assertOk()
        ->assertHeaderMissing('Access-Control-Allow-Origin');
});

it('returns cors headers if the origin is in platform domains', function () {
    config(['cors.allowed_origins' => [
        'not-matching.com',
        'also-not-matching.com',
    ]]);

    Route::get('/test-route', fn () => 'All good!')
        ->middleware(HandleCors::class);

    PlatformDomain::factory()->create(['domain' => 'a.domain.com']);
    PlatformDomain::factory()->create(['domain' => 'b.domain.com']);
    PlatformDomain::factory()->create(['domain' => 'domain.com']);

    $this->get('/test-route', [
        'Origin' => 'https://b.domain.com/',
    ])
        ->assertOk()
        ->assertHeader('Access-Control-Allow-Origin', 'https://b.domain.com/');
});

it('returns cors headers if the origin is explicitly allowed in cors config', function () {
    config(['cors.allowed_origins' => [
        'mycrm.finance',
        'other-allowed.com',
    ]]);

    Route::get('/test-route', fn () => 'All good!')
        ->middleware(HandleCors::class);

    $this->get('/test-route', [
        'Origin' => 'https://mycrm.finance',
    ])
        ->assertOk()
        ->assertHeader('Access-Control-Allow-Origin', 'https://mycrm.finance');
});

it('does not return cors headers if the origin has no matching platform domain or cors config entry', function () {
    config(['cors.allowed_origins' => [
        'mycrm.finance',
        'other-allowed.com',
    ]]);

    Route::get('/test-route', fn () => 'All good!')
        ->middleware(HandleCors::class);

    PlatformDomain::factory()->create(['domain' => 'safe.domain.com']);

    $this->get('/test-route', [
        'Origin' => 'https://evil.com',
    ])
        ->assertOk()
        ->assertHeaderMissing('Access-Control-Allow-Origin');
});

it('does not return cors headers when origin header is missing', function () {
    config(['cors.allowed_origins' => [
        'mycrm.finance',
        'other-allowed.com',
    ]]);

    Route::get('/test-route', fn () => 'All good!')
        ->middleware(HandleCors::class);

    PlatformDomain::factory()->create(['domain' => 'mycrm.finance']);

    $this->get('/test-route')
        ->assertOk()
        ->assertHeaderMissing('Access-Control-Allow-Origin');
});
