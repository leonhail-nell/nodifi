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
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Auth\Guard;
use Illuminate\Support\Facades\App;
use stdClass;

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

    public function user(): ?Authenticatable
    {
        if (! is_null($this->user)) {
            return $this->user;
        }

        if (! filled($this->token)) {
            return null;
        }

        return $this->user = $this->authenticateViaToken($this->token);
    }

    public function validate(array $credentials = [])
    {
        return ! is_null((new static($this->token))->user());
    }

    private function authenticateViaToken(string $token): ?User
    {
        $keySet = new CachedKeySet(
            $this->resolveJwksUrl($token),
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

    private function resolveJwksUrl(string $token): string
    {
        $jwt = $this->decodeJwt($token);
        $aud = data_get($jwt, 'aud');

        return match ($aud) {
            'api://mycrm' => config('auth.mycrm.production.jwks'),
            'api://uat.mycrm' => config('auth.mycrm.uat.jwks'),
            'api://qa.mycrm' => config('auth.mycrm.qa.jwks'),
            default => config('auth.mycrm.sit.jwks'),
        };
    }

    private function decodeJwt(string $token): stdClass
    {
        $body = data_get(explode('.', $token), 1);

        return JWT::jsonDecode(JWT::urlsafeB64Decode($body));
    }
}
