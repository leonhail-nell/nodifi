<?php

use App\Csp\NodifiPolicy;
use App\Http\Middleware\IdentifyRequest;
use App\Http\Middleware\InitializeTenancyByPlatformContextOrDomain;
use App\Http\Middleware\ResolvePlatformContext;
use App\Providers\AppServiceProvider;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Lottery;
use Spatie\Csp\AddCspHeaders;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;

return Application::configure(basePath: dirname(__DIR__))
    ->withProviders([
        \SocialiteProviders\Manager\ServiceProvider::class,
    ])
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            Route::middleware([
                'universal',
                'web',
                ResolvePlatformContext::class,
                InitializeTenancyByPlatformContextOrDomain::class,
            ])->group(__DIR__.'/../routes/tenant.php');

            Route::middleware([
                PreventAccessFromCentralDomains::class,
                ResolvePlatformContext::class,
                InitializeTenancyByPlatformContextOrDomain::class,
                'throttle:tenant',
                'auth.token',
                'store.keys',
                'guest.app.validation',
                'resource.links',
                'nodifi.services',
                'wildcard.include',
            ])->group(__DIR__.'/../routes/json-api.php');

            $nodifiEnabled = config('features.nodifi_portal.enabled');

            if (! app()->runningUnitTests() && $nodifiEnabled) {
                $nodifiEnabled = Lottery::odds(config('features.nodifi_portal.chances'), config('features.nodifi_portal.out_of'))->choose();
            }

            foreach (
                [
                    ...$nodifiEnabled ? array_filter(config('app.nodifi_domains')) : [],
                    ...array_filter(config('app.afx_domains')),
                    ...array_map(fn (string $domain) => "{group}.{$domain}", array_filter(config('app.introducer_portal_domains') ?: [])),
                    ...array_map(fn (string $domain) => "{group}.{$domain}", array_filter(config('app.customer_portal_domains') ?: [])),
                ] as $domain
            ) {
                Route::domain($domain)->middleware([
                    'universal',
                    'tenant',
                    'web',
                    'tenant',
                    ResolvePlatformContext::class,
                    IdentifyRequest::class,
                    AddCspHeaders::class.':'.NodifiPolicy::class,
                ])->group(__DIR__.'/../routes/platform.php');
            }

            if (isInertia($nodifiEnabled)) {
                Route::middleware([
                    'universal',
                    'tenant',
                    'web',
                ])->group(__DIR__.'/../routes/inertia.php');
            }

            Route::name('passport.')
                ->middleware([
                    InitializeTenancyByPlatformContextOrDomain::class,
                    PreventAccessFromCentralDomains::class,
                ])
                ->namespace('Laravel\Passport\Http\Controllers')
                ->prefix(config('passport.path', 'oauth'))
                ->group(__DIR__.'/../vendor/laravel/passport/routes/web.php');
        }
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->redirectGuestsTo(fn () => route('login'));
        $middleware->redirectUsersTo(AppServiceProvider::HOME);

        $middleware->throttleApi();

        $middleware->validateCsrfTokens(except: [
            'oauth/*',
            'salesforce/*',
            'webhooks/*',
        ]);

        $middleware->append([
            \App\Http\Middleware\ResolvePlatformContext::class,
        ]);

        $middleware->web([
            \App\Http\Middleware\HandleEmbedding::class,
            \App\Http\Middleware\HandleInertiaRequests::class,
        ]);

        $middleware->group('universal', []);

        $middleware->group('tenant', [
            \App\Http\Middleware\ResolvePlatformContext::class,
            \App\Http\Middleware\InitializeTenancyByPlatformContextOrDomain::class,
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
        __DIR__.'/../app/OpenApi/Commands',
        __DIR__.'/../app/Console/Commands/Tenants',
    ])
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
