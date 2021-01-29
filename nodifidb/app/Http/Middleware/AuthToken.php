<?php

namespace App\Http\Middleware;

use Carbon\Carbon;
use Closure;

/**
 * note:
 * * solution source: https://stackoverflow.com/questions/44145080/laravel-passport-get-client-id-by-access-token
 * * Update if Passport package gets a breaking change
 */
class AuthToken
{
    /**
     * env.not.prod - Prevents access when on production environment (use this middleware for test routes and local development tools)
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        $bearerToken = $request->bearerToken();

        if (is_null($bearerToken)) return $next($request);

        $client = $this->getClient($bearerToken);

        config([
            'auth.token.active' => $client->exists() && $this->isTokenActive($client->expires_at)
        ]);

        return $next($request);
    }

    private function getTokenId($bearerToken)
    {
        $token = (new \Lcobucci\JWT\Parser())->parse($bearerToken);

        return $token->getClaim('jti');
    }

    private function getClient($bearerToken)
    {
        $tokenId = $this->getTokenId($bearerToken);

        $token = new \Laravel\Passport\Token;
        return $token->setConnection('central')->find($tokenId);
    }

    private function isTokenActive($expires_at) {
        return Carbon::now() < Carbon::parse($expires_at);
    }
}
