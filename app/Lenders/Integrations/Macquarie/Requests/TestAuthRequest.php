<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\Requests;

use App\Lenders\Integrations\Macquarie\Connectors\MacquarieConnector;
use App\Lenders\Requests\TestCredentialsRequest as BaseTestCredentialsRequest;
use Sammyjo20\Saloon\Constants\Saloon;
use Sammyjo20\Saloon\Http\Auth\BasicAuthenticator;
use Sammyjo20\Saloon\Interfaces\AuthenticatorInterface;
use Sammyjo20\Saloon\Traits\AuthenticatesRequests;
use Sammyjo20\Saloon\Traits\Plugins\HasJsonBody;

class TestAuthRequest extends BaseTestCredentialsRequest
{
    use AuthenticatesRequests;
    use HasJsonBody;

    protected ?string $connector = MacquarieConnector::class;

    protected ?string $method = Saloon::POST;

    public function defaultAuth(): ?AuthenticatorInterface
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

    public function defineEndpoint(): string
    {
        return '/macquarie/v1/oauth20/token';
    }

}
