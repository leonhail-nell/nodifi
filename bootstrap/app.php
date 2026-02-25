<?php

use App\Csp\NodifiPolicy;
use App\Csp\NodifiReportOnlyPolicy;
use App\Http\Middleware\IdentifyRequest;
use App\Http\Middleware\ResolvePlatformContext;
use App\Providers\AppServiceProvider;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;
use Spatie\Csp\AddCspHeaders;

return Application::configure(basePath: dirname(__DIR__))
    ->withProviders([
        \SocialiteProviders\Manager\ServiceProvider::class,
    ])
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        apiPrefix: '',
        then: function () {
            // trigger CI, dangit
            Route::middleware([
                'web',
                ResolvePlatformContext::class,
            ])->group(__DIR__.'/../routes/tenant.php');

            Route::middleware([
                ResolvePlatformContext::class,
                'throttle:tenant',
                'auth.token',
                'store.keys',
                'guest.app.validation',
                'resource.links',
                'nodifi.services',
                'wildcard.include',
            ])->group(__DIR__.'/../routes/json-api.php');

            // Register the platform routes after all service providers have finished booting to ensure
            // routes from service providers (including those from packages) are registered first and the catch-all
            // route is registered last.
            app()->booted(function () {
                foreach (
                    [
                        ...array_filter(config('app.nodifi_domains')),
                        ...array_filter(config('app.afx_domains')),
                        ...array_map(fn (string $domain) => "{group}.{$domain}", array_filter(config('app.introducer_portal_domains') ?: [])),
                        ...array_map(fn (string $domain) => "{group}.{$domain}", array_filter(config('app.customer_portal_domains') ?: [])),
                    ] as $domain
                ) {
                    Route::domain($domain)->middleware([
                        'web',
                        ResolvePlatformContext::class,
                        IdentifyRequest::class,
                        AddCspHeaders::class.':'.NodifiPolicy::class,
                        AddCspHeaders::class.':'.NodifiReportOnlyPolicy::class,
                    ])->group(__DIR__.'/../routes/platform.php');
                }
            });

            Route::name('passport.')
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
            \App\Http\Middleware\HandleImpersonation::class,
        ]);

        $middleware->api([
            \App\Http\Middleware\HandleImpersonation::class,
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
            \App\Http\Middleware\HandleImpersonation::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
            \App\Http\Middleware\AuthToken::class,
            \Illuminate\Auth\Middleware\Authenticate::class,
            \App\Http\Middleware\AuthenticateWithGuest::class,
            \Illuminate\Session\Middleware\AuthenticateSession::class,
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
            \Illuminate\Auth\Middleware\Authorize::class,
        ]);
    })
    ->withCommands([
        __DIR__.'/../app/OpenApi/Commands',
    ])
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
