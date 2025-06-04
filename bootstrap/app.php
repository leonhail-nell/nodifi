<?php

use App\Providers\AppServiceProvider;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomain;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;

return Application::configure(basePath: dirname(__DIR__))
    ->withProviders([
        \SocialiteProviders\Manager\ServiceProvider::class,
    ])
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
        then: function () {
            Route::middleware([
                'universal',
                'tenant',
                'web',
            ])->group(__DIR__ . '/../routes/tenant.php');


            if (isAssetFinanceExchange()) {
                Route::middleware([
                    'universal',
                    'tenant',
                    'web',
                ])->group(__DIR__ . '/../routes/asset-finance-exchange.php');
            }

            if (isNodifiPortal()) {
                Route::middleware([
                    'universal',
                    'tenant',
                    'web',
                ])->group(__DIR__ . '/../routes/nodifi-portal.php');
            }

            if (isPartnerPortal()) {
                Route::middleware([
                    'universal',
                    'tenant',
                    'web',
                ])->group(__DIR__ . '/../routes/partner-portal.php');
            }

            if (isInertia()) {
                Route::middleware([
                    'universal',
                    'tenant',
                    'web',
                ])->group(__DIR__ . '/../routes/inertia.php');
            }

            Route::middleware([
                InitializeTenancyByDomain::class,
                PreventAccessFromCentralDomains::class,
                'throttle:tenant',
                'auth.token',
                'store.keys',
                'guest.app.validation',
                'resource.links',
                'nodifi.services',
                'wildcard.include',
            ])->group(__DIR__ . '/../routes/json-api.php');

            Route::name('passport.')
                ->middleware([
                    InitializeTenancyByDomain::class,
                    PreventAccessFromCentralDomains::class,
                ])
                ->namespace('Laravel\Passport\Http\Controllers')
                ->prefix(config('passport.path', 'oauth'))
                ->group(__DIR__ . '/../vendor/laravel/passport/routes/web.php');
        }
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->redirectGuestsTo(fn() => route('login'));
        $middleware->redirectUsersTo(AppServiceProvider::HOME);

        $middleware->throttleApi();

        $middleware->validateCsrfTokens(except: [
            'oauth/*',
            'salesforce/*',
            'webhooks/*',
        ]);

        $middleware->append([
            \App\Http\Middleware\HandleBrowserTests::class,
        ]);

        $middleware->web([
            \App\Http\Middleware\HandleEmbedding::class,
            \App\Http\Middleware\HandleInertiaRequests::class,
        ]);

        $middleware->group('universal', []);

        $middleware->group('tenant', [
            \Stancl\Tenancy\Middleware\InitializeTenancyByDomain::class,
        ]);

        $middleware->replace(
            \Illuminate\Http\Middleware\TrustProxies::class,
            \App\Http\Middleware\TrustProxies::class
        );

        $middleware->replace(
            \Illuminate\Http\Middleware\HandleCors::class,
            \App\Http\Middleware\HandleCors::class,
        );

        $middleware->statefulApi();

        $middleware->alias([
            'auth.guest' => \App\Http\Middleware\AuthenticateWithGuest::class,
            'auth.token' => \App\Http\Middleware\AuthToken::class,
            'client' => \Laravel\Passport\Http\Middleware\CheckClientCredentials::class,
            'debug' => \App\Http\Middleware\Debug::class,
            'feature' => \App\Http\Middleware\FeatureFlag::class,
            'guest.app.validation' => \App\Http\Middleware\GuestAppValidation::class,
            'headers' => \App\Http\Middleware\Headers::class,
            'nodifi.services' => \App\Http\Middleware\NodifiServices::class,
            'password.require' => \App\Http\Middleware\RequirePassword::class,
            'request.identify' => \App\Http\Middleware\IdentifyRequest::class,
            'resource.links' => \App\Http\Middleware\ResourceLinks::class,
            'resource.validate' => \App\Http\Middleware\Validation::class,
            'role' => \App\Http\Middleware\EnsureUserHasRole::class,
            'store.keys' => \App\Http\Middleware\StoreKeys::class,
            'wildcard.include' => \App\Http\Middleware\WildcardInclude::class,
        ]);

        $middleware->priority([
            \Illuminate\Session\Middleware\StartSession::class,
            \App\Http\Middleware\HandleEmbedding::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
            \App\Http\Middleware\AuthToken::class,
            \Illuminate\Auth\Middleware\Authenticate::class,
            \App\Http\Middleware\AuthenticateWithGuest::class,
            \Illuminate\Session\Middleware\AuthenticateSession::class,
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
            \Illuminate\Auth\Middleware\Authorize::class,
            \App\Http\Middleware\HandleInertiaRequests::class,
        ]);
    })
    ->withCommands([
        __DIR__ . '/../app/OpenApi/Commands',
        __DIR__ . '/../app/Console/Commands/Tenants',
    ])
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
