<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\Requests;

use App\Lenders\Contracts\ShouldTraceRequest;
use App\Lenders\Credentials\Credentials;
use App\Lenders\Integrations\Wisr\Connectors\WisrConnector;
use App\Lenders\Integrations\Wisr\Credentials\Wisr;
use App\Lenders\Integrations\Wisr\DataTransferObjects\RateEstimate;
use App\Lenders\Integrations\Wisr\DataTransferObjects\Response\StartLoanApplication;
use App\Lenders\Requests\AuthenticatedLenderRequest;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;

final class RequestRateEstimateRequest extends AuthenticatedLenderRequest implements HasBody, ShouldTraceRequest
{
    use HasJsonBody;

    protected ?string $connector = WisrConnector::class;

    /** @var Wisr */
    protected Credentials $credentials;

    protected Method $method = Method::POST;

    public function createDtoFromResponse(Response $response): mixed
    {
        return rescue(fn () => StartLoanApplication::fromSaloon($response));
    }

    public function defaultHeaders(): array
    {
        return [
            'partner-id' => $this->credentials->partnerId,
            'partner-company-id' => $this->credentials->partnerCompanyId,
        ];
    }

    public function resolveEndpoint(): string
    {
        return 'application/rateestimate';
    }

    protected function defaultBody(): array
    {
        return RateEstimate::fromModel($this->application)->toArray();
    }
}
