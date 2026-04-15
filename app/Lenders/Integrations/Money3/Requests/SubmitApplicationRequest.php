<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Money3\Requests;

use App\Lenders\Contracts\ShouldTraceRequest;
use App\Lenders\Credentials\Credentials;
use App\Lenders\Integrations\Money3\Connectors\Money3Connector;
use App\Lenders\Integrations\Money3\Credentials\Money3;
use App\Lenders\Integrations\Money3\DataTransferObjects\Response\SubmitLoanApplication;
use App\Lenders\Integrations\Money3\DataTransferObjects\SubmitApplication;
use App\Lenders\Requests\AuthenticatedLenderRequest;
use Saloon\Contracts\Authenticator;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Auth\TokenAuthenticator;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;

final class SubmitApplicationRequest extends AuthenticatedLenderRequest implements HasBody, ShouldTraceRequest
{
    use HasJsonBody;

    protected ?string $connector = Money3Connector::class;

    /** @var Money3 */
    protected Credentials $credentials;

    protected Method $method = Method::POST;

    public function createDtoFromResponse(Response $response): mixed
    {
        return SubmitLoanApplication::fromSaloon($response);
    }

    public function getAuthenticator(): Authenticator
    {
        return new TokenAuthenticator(
            config('services.money-3.secret')
        );
    }

    public function resolveEndpoint(): string
    {
        return 'loans';
    }

    protected function defaultBody(): array
    {
        return SubmitApplication::fromModel($this->application)
            ->withBroker($this->application->userConnector, $this->credentials)
            ->toArray();
    }
}
