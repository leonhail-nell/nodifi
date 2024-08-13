<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\Requests;

use App\Lenders\Integrations\Macquarie\Connectors\MacquarieConnector;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\Response\Authenticate;
use Saloon\Contracts\Authenticator;
use Saloon\Contracts\Body\HasBody;
use Saloon\Contracts\Response;
use Saloon\Enums\Method;
use Saloon\Http\Auth\BasicAuthenticator;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;
use Saloon\Traits\Request\HasConnector;

final class AuthenticateRequest extends Request implements HasBody
{
    use HasConnector;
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

    public function createDtoFromResponse(Response $response): mixed
    {
        return Authenticate::fromSaloon($response);
    }

    protected function defaultBody(): array
    {
        return [];
    }
}
