<?php

namespace App\Providers;

use App\Auth\MyCrmGuard;
use App\Enums\ClientApi\Scope;
use App\Observers\TokenObserver;
use App\Policies\PlatformPolicy;
use App\Policies\TenantPolicy;
use App\Policies\UserPolicy;
use App\Tenant;
use App\User;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Laravel\Passport\Passport;
use Laravel\Passport\Token;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomain;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array
     */
    protected $policies = [
        User::class => UserPolicy::class,
        Tenant::class => TenantPolicy::class,
    ];

    public function register(): void
    {
        Passport::ignoreMigrations();
        Passport::ignoreRoutes();
    }

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        // Observe token creation to add two factor authentication checks.
        Token::observe(TokenObserver::class);

        // Laravel Passport
        Passport::loadKeysFrom(storage_path('/'));

        // expiry
        Passport::tokensExpireIn(now()->addMinutes(5));

        Passport::tokensCan([
            Scope::ReadTeamMembers->value => 'Read broker team members in a group.',
            Scope::SubmitLeads->value => 'Submit application Lead records.',
        ]);

        Route::group([
            'as' => 'passport.',
            'middleware' => [
                InitializeTenancyByDomain::class,
                PreventAccessFromCentralDomains::class,
            ],
            'prefix' => config('passport.path', 'oauth'),
            'namespace' => 'Laravel\Passport\Http\Controllers',
        ], function () {
            $this->loadRoutesFrom(base_path('vendor/laravel/passport/routes/web.php'));
        });

        Auth::extend('mycrm', fn () => new MyCrmGuard(request()->bearerToken() ?? ''));

        // Global authorization gates for handling Partner Portals and Nodifi Resources
        Gate::define('accessAfx', [PlatformPolicy::class, 'accessAfx']);
        Gate::define('accessNodifi', [PlatformPolicy::class, 'accessNodifi']);
    }
}
