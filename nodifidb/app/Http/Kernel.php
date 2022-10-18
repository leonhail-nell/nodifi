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
        \Fruitcake\Cors\HandleCors::class,
        \App\Http\Middleware\CheckForMaintenanceMode::class,
        \Illuminate\Foundation\Http\Middleware\ValidatePostSize::class,
        \App\Http\Middleware\TrimStrings::class,
        \Illuminate\Foundation\Http\Middleware\ConvertEmptyStringsToNull::class,
        \App\Http\Middleware\TrustProxies::class,
    ];

    /**
     * The application's route middleware groups.
     *
     * @var array
     */
    protected $middlewareGroups = [
        'web' => [
            \Stancl\Tenancy\Middleware\PreventAccessFromTenantDomains::class,
            \App\Http\Middleware\EncryptCookies::class,
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            \Illuminate\Session\Middleware\StartSession::class,
            // \Illuminate\Session\Middleware\AuthenticateSession::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
            \App\Http\Middleware\VerifyCsrfToken::class,
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
            \App\Http\Middleware\TenantVisitor::class,
        ],

        'api' => [
            \Stancl\Tenancy\Middleware\PreventAccessFromTenantDomains::class,
            'bindings',
        ],
    ];

    /**
     * The application's route middleware.
     *
     * These middleware may be assigned to groups or used individually.
     *
     * @var array
     */
    protected $routeMiddleware = [
        'auth'                 => \App\Http\Middleware\Authenticate::class,
        'auth.basic'           => \Illuminate\Auth\Middleware\AuthenticateWithBasicAuth::class,
        'bindings'             => \Illuminate\Routing\Middleware\SubstituteBindings::class,
        'cache.headers'        => \Illuminate\Http\Middleware\SetCacheHeaders::class,
        'can'                  => \Illuminate\Auth\Middleware\Authorize::class,
        'redirect.login'       => \App\Http\Middleware\RedirectLogin::class,
        'signed'               => \Illuminate\Routing\Middleware\ValidateSignature::class,
        'throttle'             => \Illuminate\Routing\Middleware\ThrottleRequests::class,
        'verified'             => \Illuminate\Auth\Middleware\EnsureEmailIsVerified::class,
        'headers'              => \App\Http\Middleware\Headers::class,
        'store.keys'           => \App\Http\Middleware\StoreKeys::class,
        // 'group.tenants'     => \App\Http\Middleware\GroupTenants::class,
        'resource.validate'    => \App\Http\Middleware\Validation::class,
        'internal.only'        => \App\Http\Middleware\InternalOnly::class,
        'integrators.only'     => \App\Http\Middleware\IntegratorsOnly::class,
        'auth.token'           => \App\Http\Middleware\AuthToken::class,
        'debug'                => \App\Http\Middleware\Debug::class,
        'nodifi.services'      => \App\Http\Middleware\NodifiServices::class,
        'resource.calculate'   => \App\Http\Middleware\Calculation::class,
        'guest.app.validation' => \App\Http\Middleware\GuestAppValidation::class,
        'lead.expand'          => \App\Http\Middleware\LeadExpand::class,
        'resource.links'       => \App\Http\Middleware\ResourceLinks::class,
        'wildcard.include'     => \App\Http\Middleware\WildcardInclude::class,
        'request.identify'     => \App\Http\Middleware\IdentifyRequest::class,
        'feature'              => FeatureFlag::class,
    ];

    /**
     * The priority-sorted list of middleware.
     *
     * This forces non-global middleware to always be in the given order.
     *
     * @var array
     */
    protected $middlewarePriority = [
        \Stancl\Tenancy\Middleware\PreventAccessFromTenantDomains::class,
        \Stancl\Tenancy\Middleware\InitializeTenancy::class,
        \Illuminate\Session\Middleware\StartSession::class,
        \Illuminate\View\Middleware\ShareErrorsFromSession::class,
        \App\Http\Middleware\AuthToken::class,
        \App\Http\Middleware\Authenticate::class,
        \Illuminate\Session\Middleware\AuthenticateSession::class,
        \Illuminate\Routing\Middleware\SubstituteBindings::class,
        \Illuminate\Auth\Middleware\Authorize::class,
    ];
}
