<?php

declare(strict_types=1);

namespace App\Lenders\Wisr\Requests;

use App\Lenders\Wisr\Connectors\WisrConnector;
use App\Lenders\Wisr\DataTransferObjects\RateEstimate;
use App\Lenders\Wisr\DataTransferObjects\Response\StartLoanApplication;
use App\Models\Application\Application;
use App\Nodifi\Lenders\Requests\SubmitApplicationRequest as BaseSubmitApplicationRequest;
use Sammyjo20\Saloon\Constants\Saloon;
use Sammyjo20\Saloon\Http\SaloonResponse;
use Sammyjo20\Saloon\Traits\Plugins\CastsToDto;
use Sammyjo20\Saloon\Traits\Plugins\HasJsonBody;

final class RequestRateEstimateRequest extends BaseSubmitApplicationRequest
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
            'subscription-key' => $this->credentials->subscriptionKey,
            'partner-company-id' => $this->credentials->partnerCompanyId,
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
