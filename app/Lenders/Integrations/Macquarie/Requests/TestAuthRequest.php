<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\Requests;

use App\Lenders\Integrations\Macquarie\Connectors\MacquarieConnector;
use App\Lenders\Requests\TestCredentialsRequest as BaseTestCredentialsRequest;
use Saloon\Contracts\Authenticator;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Auth\BasicAuthenticator;
use Saloon\Traits\Auth\AuthenticatesRequests;
use Saloon\Traits\Body\HasJsonBody;

class TestAuthRequest extends BaseTestCredentialsRequest implements HasBody
{
    use AuthenticatesRequests;
    use HasJsonBody;

    protected ?string $connector = MacquarieConnector::class;

    protected Method $method = Method::POST;

    public function defaultAuth(): ?Authenticator
    {
        return new BasicAuthenticator(
            config('services.macquarie.api-key'),
            config('services.macquarie.api-secret')
        );
    }

    public function defaultQuery(): array
    {
        return [
            'grant_type' => 'client_credentials',
            'scope' => 'leasing',
        ];
    }

    public function resolveEndpoint(): string
    {
        return '/macquarie/v1/oauth20/token';
    }

}
