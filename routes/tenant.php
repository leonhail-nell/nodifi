<?php

use App\Http\Controllers\Auth;
use App\Http\Controllers\Pages\GlassGuidePageController;
use App\Http\Middleware\EncryptCookies;
use App\Http\Middleware\VerifyCsrfToken;
use Illuminate\Support\Facades\Route;
use Laravel\Sanctum\Http\Controllers\CsrfCookieController;
use Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomain;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;

/*
|--------------------------------------------------------------------------
| Tenant Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['universal', InitializeTenancyByDomain::class])->group(function () {
    Route::get('login/{provider}', [Auth\ProviderLoginController::class, 'redirectToProvider'])->name('sso-login');
    Route::get('login/{provider}/callback', [Auth\ProviderLoginController::class, 'handleProviderCallback'])->name('sso-callback');

    Route::post('salesforce/authorise', Auth\AuthoriseSalesForceCanvas::class)->name('authorise-salesforce-canvas');

    Route::middleware(
        PreventAccessFromCentralDomains::class,
        EncryptCookies::class,
        VerifyCsrfToken::class,
        'auth',
        'throttle:tenant'
    )->group(function () {
        // Inertia page routes.
        Route::inertia('/', 'IndexPage')->name('inertia.index');
        Route::get('/glass-guide', GlassGuidePageController::class)->name('inertia.glass-guide');
        Route::inertia('/home', 'HomePage')->name('inertia.home');
        Route::inertia('/contacts', 'ContactPage')->name('inertia.contacts');

        // Sanctum API routes.
        Route::prefix('api/v2')->group(function () {
            Route::get('/csrf-cookie', [CsrfCookieController::class, 'show'])->name('api.v2.csrf-cookie');
        })->middleware(EnsureFrontendRequestsAreStateful::class);
    });
});
