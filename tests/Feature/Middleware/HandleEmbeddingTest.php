<?php

declare(strict_types=1);

use App\Http\Controllers\Auth\ProviderLoginController;
use App\Http\Middleware\HandleEmbedding;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Middleware');

it('redirects to sso when conditions are met', function () {
    Route::get('/test-route', fn () => 'All good!')
        ->middleware(HandleEmbedding::class);

    config(['features.login_with_mycrm.enabled' => true]);

    $this
        ->get('/test-route?embed=mycrm')
        ->assertRedirectToRoute('sso-login', [
            'okta',
        ]);
});

it('redirects to sso when autheticated flag is not set', function () {
    Route::get('/test-route', fn () => 'All good!')
        ->middleware(HandleEmbedding::class);

    config(['features.login_with_mycrm.enabled' => true]);
    config(['features.login_with_mycrm_session_flag.enabled' => true]);

    $this
        ->get('/test-route?embed=mycrm')
        ->assertRedirectToRoute('sso-login', [
            'okta',
        ]);
});

it('redirects to sso using full middleware stack', function () {
    config(['features.login_with_mycrm.enabled' => true]);

    $this
        ->get(route('inertia.home').'?embed=mycrm')
        ->assertRedirectToRoute('sso-login', [
            'okta',
        ]);
});

it('stores redirect url in session', function () {
    Route::get('/test-route', fn () => 'All good!')
        ->middleware(HandleEmbedding::class);

    config(['features.login_with_mycrm.enabled' => true]);

    $this
        ->get('/test-route?embed=mycrm')
        ->assertRedirectToRoute('sso-login', [
            'okta',
        ]);

    $this->assertEquals('http://nodifi.testing.localhost/test-route?embed=mycrm', Session::get('url.intended'));
});

it('doesnt redirect when feature is disabled', function () {
    Route::get('/test-route', fn () => 'All good!')
        ->middleware(HandleEmbedding::class);

    config(['features.login_with_mycrm.enabled' => false]);

    $this
        ->get('/test-route?embed=mycrm')
        ->assertOk()
        ->assertContent('All good!');
});

it('doesnt redirect when query parameter isnt present', function () {
    Route::get('/test-route', fn () => 'All good!')
        ->middleware(HandleEmbedding::class);

    config(['features.login_with_mycrm.enabled' => true]);

    $this
        ->get('/test-route')
        ->assertOk()
        ->assertContent('All good!');
});

it('doesnt redirect when already authenticated', function () {
    Route::get('/test-route', fn () => 'All good!')
        ->middleware(HandleEmbedding::class);

    config(['features.login_with_mycrm.enabled' => true]);

    $this
        ->actingAs($this->resolveActor('user'))
        ->get('/test-route?embed=mycrm')
        ->assertOk()
        ->assertContent('All good!');
});

it('doesnt redirect when authenticated flag is set', function () {
    Route::get('/test-route', fn () => 'All good!')
        ->middleware(HandleEmbedding::class);

    config(['features.login_with_mycrm.enabled' => true]);
    config(['features.login_with_mycrm_session_flag.enabled' => true]);

    $this
        ->actingAs($this->resolveActor('user'))
        ->withSession([ProviderLoginController::HAS_COMPLETED_OAUTH_FLAG => true])
        ->get('/test-route?embed=mycrm')
        ->assertOk()
        ->assertContent('All good!');
});

it('redirects when a user has not recently authenticated', function () {
    Route::get('/test-route', fn () => 'All good!')
        ->middleware(HandleEmbedding::class);

    config(['features.login_with_mycrm.enabled' => true]);
    config(['features.login_with_mycrm_session_flag.enabled' => true]);

    $this
        ->actingAs($this->resolveActor('user'))
        ->get('/test-route?embed=mycrm')
        ->assertRedirectToRoute('sso-login', [
            'okta',
        ]);
});
