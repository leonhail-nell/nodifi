<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\Requests;

use App\Lenders\Contracts\ShouldTraceRequest;
use App\Lenders\Credentials\Credentials;
use App\Lenders\Integrations\Wisr\Connectors\WisrConnector;
use App\Lenders\Integrations\Wisr\DataTransferObjects\RateEstimate;
use App\Lenders\Integrations\Wisr\DataTransferObjects\Response\StartLoanApplication;
use App\Lenders\Requests\AuthenticatedLenderRequest;
use Sammyjo20\Saloon\Constants\Saloon;
use Sammyjo20\Saloon\Http\SaloonResponse;
use Sammyjo20\Saloon\Traits\Plugins\CastsToDto;
use Sammyjo20\Saloon\Traits\Plugins\HasJsonBody;

final class RequestRateEstimateRequest extends AuthenticatedLenderRequest implements ShouldTraceRequest
{
    use CastsToDto;
    use HasJsonBody;

    protected ?string $connector = WisrConnector::class;

    /** @var \App\Lenders\Integrations\Wisr\Credentials\Wisr */
    protected Credentials $credentials;

    protected ?string $method = Saloon::POST;

    protected function castToDto(SaloonResponse $response): StartLoanApplication
    {
        return StartLoanApplication::fromSaloon($response);
    }

    public function defaultHeaders(): array
    {
        return [
            'partner-id' => $this->credentials->partnerId,
            'partner-company-id' => $this->credentials->partnerCompanyId,
        ];
    }

    public function defineEndpoint(): string
    {
        return 'application/rateestimate';
    }

    public function payload(): array
    {
        return RateEstimate::fromModel($this->application)->toArray();
    }
}
