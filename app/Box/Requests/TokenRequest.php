<?php

namespace App\Box\Requests;

use App\Box\Connector\BoxAuthenticationConnector;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Date;
use Lcobucci\JWT\Configuration;
use Lcobucci\JWT\Encoding\ChainedFormatter;
use Sammyjo20\Saloon\Http\SaloonRequest;
use Sammyjo20\Saloon\Http\SaloonResponse;
use Sammyjo20\Saloon\Traits\Plugins\CastsToDto;
use Sammyjo20\Saloon\Traits\Plugins\HasJsonBody;

class TokenRequest extends SaloonRequest
{
    use HasJsonBody;
    use CastsToDto;

    protected ?string $connector = BoxAuthenticationConnector::class;

    protected ?string $method = 'POST';

    public function defineEndpoint(): string
    {
        return '/';
    }

    public function defaultData(): array
    {
        $boxConfiguration = config('boxapi');
        $jwtConfiguration = App::make(Configuration::class);

        $assertion = $jwtConfiguration->builder(ChainedFormatter::withUnixTimestampDates())
            ->withHeader('kid', $boxConfiguration['public_key_id'])
            ->issuedBy($boxConfiguration['au_client_id'])
            ->relatedTo($boxConfiguration['enterprise_id'])
            ->withClaim('box_sub_type', 'enterprise')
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

    protected function castToDto(SaloonResponse $response): ?string
    {
        return $response->json('access_token');
    }
}
