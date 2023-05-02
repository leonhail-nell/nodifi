<?php

use App\Http\Controllers\Auth;
use App\Http\Controllers\GlassesGuidePageController;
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
    Route::middleware('auth')->group(function () {
        Route::inertia('/', 'IndexPage')->name('inertia.index');
        Route::get('/glasses-guide', [GlassesGuidePageController::class, 'index'])->name('inertia.glasses-guide');
        Route::inertia('/home', 'HomePage')->name('inertia.home');
        Route::inertia('/contacts', 'ContactPage')->name('inertia.contacts');
    });
});
