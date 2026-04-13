<?php

use App\Csp\NodifiPolicy;
use App\Http\Middleware\EnsureUserHasRole;
use App\Http\Middleware\FeatureFlag;
use App\Http\Middleware\HandleEmbedding;
use App\Http\Middleware\HandleImpersonation;
use App\Http\Middleware\Headers;
use App\Http\Middleware\IdentifyRequest;
use App\Http\Middleware\RequirePassword;
use App\Http\Middleware\ResolvePlatformContext;
use App\Http\Middleware\Validation;
use App\Providers\AppServiceProvider;
use Illuminate\Auth\Middleware\Authenticate;
use Illuminate\Auth\Middleware\Authorize;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Middleware\HandleCors;
use Illuminate\Http\Middleware\TrustProxies;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\AuthenticateSession;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Route;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Laravel\Passport\Http\Middleware\CheckToken;
use Laravel\Passport\Passport;
use SocialiteProviders\Manager\ServiceProvider;
use Spatie\Csp\AddCspHeaders;

// Disable device code grant before routes are registered, as this application
// does not use it and the Passport v13 route file requires FQCN controllers.
Passport::$deviceCodeGrantEnabled = false;

return Application::configure(basePath: dirname(__DIR__))
    ->withProviders([
        ServiceProvider::class,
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
            ResolvePlatformContext::class,
        ]);

        $middleware->web([
            HandleEmbedding::class,
            HandleImpersonation::class,
        ]);

        $middleware->api([
            HandleImpersonation::class,
        ]);

        $middleware->replace(
            TrustProxies::class,
            App\Http\Middleware\TrustProxies::class
        );

        $middleware->replace(
            HandleCors::class,
            App\Http\Middleware\HandleCors::class,
        );

        $middleware->statefulApi();

        $middleware->alias([
            'client' => CheckToken::class,
            'feature' => FeatureFlag::class,
            'headers' => Headers::class,
            'password.require' => RequirePassword::class,
            'request.identify' => IdentifyRequest::class,
            'resource.validate' => Validation::class,
            'role' => EnsureUserHasRole::class,
        ]);

        $middleware->priority([
            StartSession::class,
            HandleEmbedding::class,
            HandleImpersonation::class,
            ShareErrorsFromSession::class,
            Authenticate::class,
            AuthenticateSession::class,
            SubstituteBindings::class,
            Authorize::class,
        ]);
    })
    ->withCommands([
        __DIR__.'/../app/OpenApi/Commands',
    ])
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
