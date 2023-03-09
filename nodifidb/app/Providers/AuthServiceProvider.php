<?php

namespace App\Providers;

use App\Policies\TenantPolicy;
use App\Policies\UserPolicy;
use App\Tenant;
use App\User;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Laravel\Passport\Passport;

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

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();
        // Laravel Passport
        Passport::loadKeysFrom(storage_path('/'));

        // expiry
        Passport::tokensExpireIn(now()->addDay());
    }
}
