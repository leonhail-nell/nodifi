<?php

namespace App\Http\Middleware;

use Carbon\Carbon;
use Closure;
use Lcobucci\JWT\Parser;

/**
 * note:
 * * solution source: https://stackoverflow.com/questions/44145080/laravel-passport-get-client-id-by-access-token
 * * Update if Passport package gets a breaking change.
 */
class AuthToken
{
    public function __construct(protected Parser $parser)
    {
    }

    /**
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        $bearerToken = $request->bearerToken();

        if (is_null($bearerToken)) {
            return $next($request);
        }

        $passportToken = $this->getPassportToken($bearerToken);

        if (is_null($passportToken)) {
            return $next($request);
        }

        $passportClient = $passportToken->client()->first();

        setMiddlewareData(self::class, $passportClient->id ?? null, 'auth.client');

        config([
            'auth.token.active' => $passportToken && $this->isTokenActive($passportToken->expires_at),
            'auth.token.invalid' => is_null($passportToken),
            'auth.token.name' => $passportToken->name,
        ]);

        return $next($request);
    }

    private function getTokenId($bearerToken)
    {
        /** @var \Lcobucci\JWT\UnencryptedToken */
        $token = $this->parser->parse($bearerToken);

        return $token->claims()->get('jti');
    }

    private function getPassportToken($bearerToken)
    {
        $tokenId = $this->getTokenId($bearerToken);

        $token = new \Laravel\Passport\Token;

        return $token->setConnection('tenant')->find($tokenId);
    }

    private function isTokenActive($expires_at)
    {
        return Carbon::now() < Carbon::parse($expires_at);
    }
}
