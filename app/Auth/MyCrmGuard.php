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

class MyCrmGuard implements Guard
{
    use GuardHelpers;

    public function __construct(private string $token)
    {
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
            app(Client::class),
            app(HttpFactory::class),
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
