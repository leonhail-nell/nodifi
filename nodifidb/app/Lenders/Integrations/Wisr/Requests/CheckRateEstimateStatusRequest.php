<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\Requests;

use App\Lenders\Integrations\Wisr\Connectors\WisrConnector;
use App\Lenders\Integrations\Wisr\DataTransferObjects\Response\CheckRateEstimateStatus;
use App\Lenders\Requests\SubmitApplicationRequest;
use App\Models\Application\Application;
use Sammyjo20\Saloon\Constants\Saloon;
use Sammyjo20\Saloon\Http\SaloonResponse;
use Sammyjo20\Saloon\Traits\Plugins\CastsToDto;
use Sammyjo20\Saloon\Traits\Plugins\HasJsonBody;

final class CheckRateEstimateStatusRequest extends SubmitApplicationRequest
{
    use CastsToDto;
    use HasJsonBody;

    protected ?string $connector = WisrConnector::class;

    protected ?string $method = Saloon::GET;

    private string $wisrApplicationId;

    public function __construct(
        Application $application,
        string $wisrApplicationId
    ) {
        $this->wisrApplicationId = $wisrApplicationId;

        parent::__construct($application);
    }

    protected function castToDto(SaloonResponse $response): CheckRateEstimateStatus
    {
        return CheckRateEstimateStatus::fromSaloon($response);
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
        return "application/{$this->wisrApplicationId}/rateestimate";
    }

    public function payload(): array
    {
        return [];
    }
}
