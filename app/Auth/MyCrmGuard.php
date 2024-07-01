<?php

declare(strict_types=1);

namespace App\Auth;

use App\User;
use Exception;
use Firebase\JWT\CachedKeySet;
use Firebase\JWT\JWT;
use GuzzleHttp\Client;
use GuzzleHttp\Psr7\HttpFactory;
use Illuminate\Auth\GuardHelpers;
use Illuminate\Contracts\Auth\Guard;
use Illuminate\Support\Facades\App;

class MyCrmGuard implements Guard
{
    use GuardHelpers;

    private Client $client;

    private HttpFactory $factory;

    public function __construct(private string $token)
    {
        $this->client = App::make(Client::class);
        $this->factory = App::make(HttpFactory::class);
    }

    public function user()
    {
        if (! is_null($this->user)) {
            return $this->user;
        }

        return $this->user = $this->authenticateViaToken($this->token);
    }

    public function validate(array $credentials = [])
    {
        return ! is_null((new static($this->token))->user());
    }

    private function authenticateViaToken(string $token): ?User
    {
        $jwksUrl = match (app()->environment()) {
            'production' => config('auth.mycrm.production.jwks'),
            'staging' => config('auth.mycrm.uat.jwks'),
            'dev' => config('auth.mycrm.qa.jwks'),
            default => config('auth.mycrm.sit.jwks'),
        };

        $keySet = new CachedKeySet(
            $jwksUrl,
            $this->client,
            $this->factory,
            app('cache.psr6'),
            null,
            true
        );

        try {
            return User::active()->firstWhere('email', data_get(JWT::decode($token, $keySet), 'sub'));
        } catch (Exception) {
        }

        return null;
    }
}
