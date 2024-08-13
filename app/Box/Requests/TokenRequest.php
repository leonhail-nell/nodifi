<?php

namespace App\Box\Requests;

use App\Box\Connector\BoxAuthenticationConnector;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Date;
use Lcobucci\JWT\Configuration;
use Lcobucci\JWT\Encoding\ChainedFormatter;
use Saloon\Contracts\Body\HasBody;
use Saloon\Contracts\Response;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;
use Saloon\Traits\Request\HasConnector;

class TokenRequest extends Request implements HasBody
{
    use HasConnector;
    use HasJsonBody;

    protected ?string $connector = BoxAuthenticationConnector::class;

    protected Method $method = Method::POST;

    public function resolveEndpoint(): string
    {
        return '/';
    }

    public function createDtoFromResponse(Response $response): mixed
    {
        return $response->json('access_token');
    }

    protected function defaultBody(): array
    {
        $boxConfiguration = config('boxapi');
        $jwtConfiguration = App::make(Configuration::class);

        $assertion = $jwtConfiguration->builder(ChainedFormatter::withUnixTimestampDates())
            ->withHeader('kid', $boxConfiguration['public_key_id'])
            ->issuedBy($boxConfiguration['au_client_id'])
            ->relatedTo($boxConfiguration['app_user_id'])
            ->withClaim('box_sub_type', 'user')
            ->permittedFor('https://api.box.com/oauth2/token')
            ->identifiedBy(uniqid('ABC'))
            ->issuedAt(Date::now())
            ->expiresAt(Date::now()->addSeconds($boxConfiguration['expiration']))
            ->getToken($jwtConfiguration->signer(), $jwtConfiguration->signingKey());

        return [
            'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
            'client_id' => $boxConfiguration['au_client_id'],
            'client_secret' => $boxConfiguration['au_client_secret'],
            'assertion' => $assertion->toString(),
        ];
    }
}
