<?php

namespace App\Http;

use App\Http\Middleware\FeatureFlag;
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
        \App\Http\Middleware\HandleBrowserTests::class,
        \App\Http\Middleware\TrustProxies::class,
        \App\Http\Middleware\HandleCors::class,
        \App\Http\Middleware\PreventRequestsDuringMaintenance::class,
        \Illuminate\Foundation\Http\Middleware\ValidatePostSize::class,
        \App\Http\Middleware\TrimStrings::class,
        \Illuminate\Foundation\Http\Middleware\ConvertEmptyStringsToNull::class,
    ];

    /**
     * The application's route middleware groups.
     *
     * @var array
     */
    protected $middlewareGroups = [
        'web' => [
            \App\Http\Middleware\EncryptCookies::class,
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            \Illuminate\Session\Middleware\StartSession::class,
            \App\Http\Middleware\HandleEmbedding::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
            \App\Http\Middleware\VerifyCsrfToken::class,
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
            \App\Http\Middleware\HandleInertiaRequests::class,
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
        'auth.guest' => \App\Http\Middleware\AuthenticateWithGuest::class,
        'cache.headers' => \Illuminate\Http\Middleware\SetCacheHeaders::class,
        'can' => \Illuminate\Auth\Middleware\Authorize::class,
        'guest' => \App\Http\Middleware\RedirectIfAuthenticated::class,
        'signed' => \Illuminate\Routing\Middleware\ValidateSignature::class,
        'throttle' => \Illuminate\Routing\Middleware\ThrottleRequests::class,
        'verified' => \Illuminate\Auth\Middleware\EnsureEmailIsVerified::class,
        'headers' => \App\Http\Middleware\Headers::class,
        'store.keys' => \App\Http\Middleware\StoreKeys::class,
        'resource.validate' => \App\Http\Middleware\Validation::class,
        'internal.only' => \App\Http\Middleware\InternalOnly::class,
        'auth.token' => \App\Http\Middleware\AuthToken::class,
        'debug' => \App\Http\Middleware\Debug::class,
        'nodifi.services' => \App\Http\Middleware\NodifiServices::class,
        'guest.app.validation' => \App\Http\Middleware\GuestAppValidation::class,
        'resource.links' => \App\Http\Middleware\ResourceLinks::class,
        'wildcard.include' => \App\Http\Middleware\WildcardInclude::class,
        'request.identify' => \App\Http\Middleware\IdentifyRequest::class,
        'feature' => FeatureFlag::class,
        'password.confirm' => \Illuminate\Auth\Middleware\RequirePassword::class,
        'client' => \Laravel\Passport\Http\Middleware\CheckClientCredentials::class,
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
        \App\Http\Middleware\AuthToken::class,
        \Illuminate\Auth\Middleware\Authenticate::class,
        \App\Http\Middleware\AuthenticateWithGuest::class,
        \Illuminate\Session\Middleware\AuthenticateSession::class,
        \Illuminate\Routing\Middleware\SubstituteBindings::class,
        \Illuminate\Auth\Middleware\Authorize::class,
    ];
}
