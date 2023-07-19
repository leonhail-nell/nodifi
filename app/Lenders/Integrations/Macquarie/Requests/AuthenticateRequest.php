<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\Requests;

use App\Lenders\Integrations\Macquarie\Connectors\MacquarieConnector;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\Response\Authenticate;
use App\Lenders\Requests\SubmitApplicationRequest;
use App\Models\Application\Application;
use Sammyjo20\Saloon\Constants\Saloon;
use Sammyjo20\Saloon\Http\Auth\BasicAuthenticator;
use Sammyjo20\Saloon\Http\SaloonResponse;
use Sammyjo20\Saloon\Interfaces\AuthenticatorInterface;
use Sammyjo20\Saloon\Traits\Plugins\CastsToDto;
use Sammyjo20\Saloon\Traits\Plugins\HasJsonBody;

final class AuthenticateRequest extends SubmitApplicationRequest
{
    use HasJsonBody;
    use CastsToDto;

    protected ?string $connector = MacquarieConnector::class;

    protected ?string $method = Saloon::POST;

    public function __construct(Application $application)
    {
        parent::__construct($application);
    }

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

    public function payload(): array
    {
        return [];
    }

    protected function castToDto(SaloonResponse $response): Authenticate
    {
        return Authenticate::fromSaloon($response);
    }
}
