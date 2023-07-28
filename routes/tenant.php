<?php

use App\Http\Controllers\Auth;
use App\Http\Controllers\Pages\ApplicationController;
use App\Http\Controllers\Pages\GlassGuidePageController;
use App\Http\Controllers\Pages\HomePageController;
use App\Http\Controllers\Pages\IntegrationsPageController;
use App\Http\Controllers\Pages\QuoteController;
use App\Http\Controllers\Pages\ScenarioController;
use App\Http\Controllers\Pages\Settings\GroupLogoController;
use App\Http\Controllers\Pages\Settings\GroupPageController;
use App\Http\Controllers\Pages\Settings\GroupThemeController;
use App\Http\Controllers\Pages\Settings\GroupTopSixLendersController;
use App\Http\Controllers\Pages\Settings\GroupWidgetController;
use App\Http\Controllers\Pages\Settings\UserDefaultGroupController;
use App\Http\Controllers\Pages\Settings\UserPageController;
use App\Http\Controllers\Pages\TickFlickController;
use App\Http\Middleware\EncryptCookies;
use App\Http\Middleware\VerifyCsrfToken;
use Illuminate\Foundation\Http\Middleware\HandlePrecognitiveRequests;
use Illuminate\Routing\Middleware\SubstituteBindings;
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
        SubstituteBindings::class,
        'auth',
        'throttle:tenant'
    )->group(function () {
        // Inertia page routes.
        Route::name('inertia.')->group(function () {
            Route::get('/home', HomePageController::class)->name('home');
            Route::redirect('/', '/home')->name('index');
            Route::inertia('/contacts', 'ContactPage')->name('contacts');
            Route::resource('scenarios', ScenarioController::class)->only([
                'index',
            ]);
            Route::resource('quotes', QuoteController::class)->only([
                'index', 'destroy',
            ]);
            Route::resource('glasses-guide', GlassGuidePageController::class)->only([
                'index',
            ]);

            Route::middleware([HandlePrecognitiveRequests::class])->group(function () {
                Route::resource('tickflick', TickFlickController::class)->only([
                    'index',
                    'store',
                ]);
            });
            Route::name('settings.')->group(function () {
                Route::resource('settings/integrations', IntegrationsPageController::class)
                    ->only(['index', 'destroy', 'update', 'store'])
                    ->parameter('integrations', 'connector');
                Route::get('settings/user', UserPageController::class)->name('user');
                Route::put('settings/user/default-group', UserDefaultGroupController::class)->name('user.default-group.update');
                Route::get('settings/group', [GroupPageController::class, 'index'])->name('group.index');
                Route::get('settings/group/{group}', GroupPageController::class)->name('group');
                Route::put('settings/group/{group}/widget', [GroupWidgetController::class, 'update'])->name('group.widget.update');
                Route::put('settings/group/{group}/top-lenders', GroupTopSixLendersController::class)->name('group.top-six-lenders.update');
                Route::post('/settings/group/{group}/logo', [GroupLogoController::class, 'store'])->name('group.logo.store');
                Route::delete('/settings/group/{group}/logo', [GroupLogoController::class, 'delete'])->name('group.logo.destroy');
                Route::put('/settings/group/{group}/theme', [GroupThemeController::class, 'update'])->name('group.theme.update');
            });

            Route::get('applications/drafts', [ApplicationController::class, 'drafts'])->name('applications.drafts');
            Route::get('applications/submissions', [ApplicationController::class, 'submissions'])->name('applications.submissions');
            Route::get('applications/settled', [ApplicationController::class, 'settled'])->name('applications.settled');
            Route::get('applications/lost', [ApplicationController::class, 'lost'])->name('applications.lost');
            Route::get('applications/archived', [ApplicationController::class, 'archived'])->name('applications.archived');
        });

        // Sanctum API routes.
        Route::prefix('api/v2')->group(function () {
            Route::get('/csrf-cookie', [CsrfCookieController::class, 'show'])->name('api.v2.csrf-cookie');
        })->middleware(EnsureFrontendRequestsAreStateful::class);
    });
});
