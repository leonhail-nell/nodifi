<?php

namespace App\Http;

use App\Http\Middleware\FeatureFlag;
use App\Http\Middleware\RequirePassword;
use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    /**
     * The application's global HTTP middleware stack.
     *
     * These middleware are run during every request to your application.
     *
     * @var array
     */
    protected $middleware = [
        Middleware\HandleBrowserTests::class,
        Middleware\TrustProxies::class,
        Middleware\HandleCors::class,
        Middleware\PreventRequestsDuringMaintenance::class,
        \Illuminate\Foundation\Http\Middleware\ValidatePostSize::class,
        Middleware\TrimStrings::class,
        \Illuminate\Foundation\Http\Middleware\ConvertEmptyStringsToNull::class,
    ];

    /**
     * The application's route middleware groups.
     *
     * @var array
     */
    protected $middlewareGroups = [
        'web' => [
            Middleware\EncryptCookies::class,
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            \Illuminate\Session\Middleware\StartSession::class,
            Middleware\HandleEmbedding::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
            Middleware\VerifyCsrfToken::class,
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
            Middleware\HandleInertiaRequests::class,
        ],

        'api' => [
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
        ],

        'universal' => [
        ],

        'tenant' => [
            \Stancl\Tenancy\Middleware\InitializeTenancyByDomain::class,
        ],
    ];

    /**
     * The application's middleware aliases.
     *
     * Aliases may be used to conveniently assign middleware to routes and groups.
     *
     * @var array
     */
    protected $middlewareAliases = [
        'auth' => \Illuminate\Auth\Middleware\Authenticate::class,
        'auth.basic' => \Illuminate\Auth\Middleware\AuthenticateWithBasicAuth::class,
        'auth.guest' => Middleware\AuthenticateWithGuest::class,
        'cache.headers' => \Illuminate\Http\Middleware\SetCacheHeaders::class,
        'can' => \Illuminate\Auth\Middleware\Authorize::class,
        'role' => Middleware\EnsureUserHasRole::class,
        'guest' => Middleware\RedirectIfAuthenticated::class,
        'signed' => \Illuminate\Routing\Middleware\ValidateSignature::class,
        'throttle' => \Illuminate\Routing\Middleware\ThrottleRequests::class,
        'verified' => \Illuminate\Auth\Middleware\EnsureEmailIsVerified::class,
        'headers' => Middleware\Headers::class,
        'store.keys' => Middleware\StoreKeys::class,
        'resource.validate' => Middleware\Validation::class,
        'auth.token' => Middleware\AuthToken::class,
        'debug' => Middleware\Debug::class,
        'nodifi.services' => Middleware\NodifiServices::class,
        'guest.app.validation' => Middleware\GuestAppValidation::class,
        'resource.links' => Middleware\ResourceLinks::class,
        'wildcard.include' => Middleware\WildcardInclude::class,
        'request.identify' => Middleware\IdentifyRequest::class,
        'feature' => FeatureFlag::class,
        'password.confirm' => \Illuminate\Auth\Middleware\RequirePassword::class,
        'client' => \Laravel\Passport\Http\Middleware\CheckClientCredentials::class,
        'password.require' => RequirePassword::class,
    ];

    /**
     * The priority-sorted list of middleware.
     *
     * This forces non-global middleware to always be in the given order.
     *
     * @var array
     */
    protected $middlewarePriority = [
        \Illuminate\Session\Middleware\StartSession::class,
        \Illuminate\View\Middleware\ShareErrorsFromSession::class,
        Middleware\AuthToken::class,
        \Illuminate\Auth\Middleware\Authenticate::class,
        Middleware\AuthenticateWithGuest::class,
        \Illuminate\Session\Middleware\AuthenticateSession::class,
        \Illuminate\Routing\Middleware\SubstituteBindings::class,
        \Illuminate\Auth\Middleware\Authorize::class,
    ];
}
