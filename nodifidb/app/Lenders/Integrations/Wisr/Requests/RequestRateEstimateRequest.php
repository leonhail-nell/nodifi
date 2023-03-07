<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\Requests;

use App\Lenders\Integrations\Wisr\Connectors\WisrConnector;
use App\Lenders\Integrations\Wisr\DataTransferObjects\RateEstimate;
use App\Lenders\Integrations\Wisr\DataTransferObjects\Response\StartLoanApplication;
use App\Lenders\Requests\SubmitApplicationRequest;
use App\Models\Application\Application;
use Sammyjo20\Saloon\Constants\Saloon;
use Sammyjo20\Saloon\Http\SaloonResponse;
use Sammyjo20\Saloon\Traits\Plugins\CastsToDto;
use Sammyjo20\Saloon\Traits\Plugins\HasJsonBody;

final class RequestRateEstimateRequest extends SubmitApplicationRequest
{
    use CastsToDto;
    use HasJsonBody;

    protected ?string $connector = WisrConnector::class;

    protected ?string $method = Saloon::POST;

    public function __construct(Application $application)
    {
        parent::__construct($application);
    }

    protected function castToDto(SaloonResponse $response): StartLoanApplication
    {
        return StartLoanApplication::fromSaloon($response);
    }

    public function defaultHeaders(): array
    {
        return [
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
            'subscription-key' => config('services.wisr.subscription-key'),
            'partner-company-id' => config('services.wisr.partner-company-id'),
            'partner-id' => $this->credentials->partnerId,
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
