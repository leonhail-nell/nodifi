<?php

declare(strict_types=1);

namespace App\Box\Connector;

use App\Box\Requests\TokenRequest;
use Illuminate\Support\Facades\Cache;
use Saloon\Http\Auth\TokenAuthenticator;
use Saloon\Http\Connector;

class BoxConnector extends Connector
{
    private const int TOKEN_REFRESH_BUFFER_TIME = 300;

    public static function resolveToken(): string
    {
        $token = Cache::get('box_token');

        if (is_null($token)) {
            $response = retry(
                [100, 300, 500, 1000, 2000],
                fn () => TokenRequest::make()->send()->throw()
            );

            $token = $response->json('access_token');
            $expiresIn = $response->json('expires_in');

            Cache::put('box_token', $token, $expiresIn - self::TOKEN_REFRESH_BUFFER_TIME);
        }

        return $token;
    }

    public function resolveBaseUrl(): string
    {
        return config('boxapi.url');
    }

    protected function defaultAuth(): TokenAuthenticator
    {
        return new TokenAuthenticator(self::resolveToken());
    }
}
