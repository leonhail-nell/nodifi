<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Requests\Consumer;

use App\Lenders\Contracts\ShouldTraceRequest;
use App\Lenders\Credentials\Credentials;
use App\Lenders\Integrations\Pepper\Connectors\PepperConnector;
use App\Lenders\Integrations\Pepper\Credentials\Pepper;
use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\SubmitApplication;
use App\Lenders\Requests\AuthenticatedLenderRequest;
use Saloon\Contracts\Authenticator;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Auth\BasicAuthenticator;
use Saloon\Traits\Body\HasJsonBody;

final class SubmitApplicationRequest extends AuthenticatedLenderRequest implements HasBody, ShouldTraceRequest
{
    use HasJsonBody;

    protected ?string $connector = PepperConnector::class;

    /** @var Pepper */
    protected Credentials $credentials;

    protected Method $method = Method::POST;

    public function getAuthenticator(): Authenticator
    {
        return new BasicAuthenticator(
            config('services.pepper.client-id'),
            config('services.pepper.client-secret')
        );
    }

    public function resolveEndpoint(): string
    {
        return 'applications/consumer';
    }

    protected function defaultBody(): array
    {
        return SubmitApplication::fromModel($this->application)
            ->withLoanWriter($this->credentials->loanWriter)
            ->withMerchant($this->credentials->merchant)
            ->toArray();
    }
}
