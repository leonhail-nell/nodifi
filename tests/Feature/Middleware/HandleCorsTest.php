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

it('does not return cors headers if the origin is not in platform domains', function () {
    config(['features.cors_via_platform_domains.enabled' => true]);

    // This config no longer has any effect
    config(['cors.allowed_origins' => [
        'https://c.domain.com/',
        'https://d.domain.com/',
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
    config(['features.cors_via_platform_domains.enabled' => true]);

    // This config no longer has any effect
    config(['cors.allowed_origins' => [
        'https://c.domain.com/',
        'https://d.domain.com/',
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
