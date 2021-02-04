<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Laravel\Passport\Passport;
use App\User;
use App\Models\Application\Kind;
use App\Policies\Application\KindPolicy; // not used yet
use App\Policies\Application\UserPolicy;
use App\Models\Passport\AuthCode;
use App\Models\Passport\Client;
use App\Models\Passport\PersonalAccessClient;
use App\Models\Passport\RefreshToken;
use App\Models\Passport\Token;

class AuthServiceProvider extends ServiceProvider
{

    /**
     * The policy mappings for the application.
     *
     * @var array
     */
    protected $policies = [
        User::class => UserPolicy::class,
        Kind::class => KindPolicy::class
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
        Passport::routes();
        Passport::$keyPath = storage_path('/');

        /**
         * note:
         *
         * * commented these out because we're not going to use the central database as
         * * the storage for our client secrets and tokens.
         * * Those will be stored in a per-tenant basis.
         */
        // Passport::useTokenModel(Token::class);
        // Passport::useClientModel(Client::class);
        // Passport::useAuthCodeModel(AuthCode::class);
        // Passport::usePersonalAccessClientModel(PersonalAccessClient::class);
        // Passport::useRefreshTokenModel(RefreshToken::class);

        // expiry
        Passport::tokensExpireIn(now()->addDay());
    }
}
