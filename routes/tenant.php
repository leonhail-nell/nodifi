<?php

use App\Http\Controllers\Auth;
use App\Http\Middleware\AuthenticateInertiaRequests;
use Illuminate\Support\Facades\Route;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomain;

/*
|--------------------------------------------------------------------------
| Tenant Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['universal', InitializeTenancyByDomain::class])->group(function () {
    Route::get('login/{provider}', [Auth\ProviderLoginController::class, 'redirectToProvider'])->name('sso-login');
    Route::get('login/{provider}/callback', [Auth\ProviderLoginController::class, 'handleProviderCallback'])->name('sso-callback');

    Route::post('salesforce/authorise', Auth\AuthoriseSalesForceCanvas::class)->name('authorise-salesforce-canvas');

    // Inertia front end routes.
    Route::middleware(AuthenticateInertiaRequests::class)->group(function () {
        Route::inertia('/', 'IndexPage');
    });
});
