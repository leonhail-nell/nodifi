<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\MoneyPlace\Requests;

use App\Lenders\Integrations\MoneyPlace\Connectors\MoneyPlaceConnector;
use App\Lenders\Integrations\MoneyPlace\DataTransferObjects\EstimateOffer;
use App\Lenders\Integrations\MoneyPlace\DataTransferObjects\Response\EstimateOfferApplication as EstimateOfferApplicationResponse;
use App\Lenders\Requests\SubmitApplicationRequest;
use App\Models\Application\Application;
use Sammyjo20\Saloon\Constants\Saloon;
use Sammyjo20\Saloon\Http\SaloonResponse;
use Sammyjo20\Saloon\Traits\Plugins\CastsToDto;
use Sammyjo20\Saloon\Traits\Plugins\HasJsonBody;

final class EstimateOfferApplication extends SubmitApplicationRequest
{
    use CastsToDto;
    use HasJsonBody;

    protected ?string $connector = MoneyPlaceConnector::class;

    protected ?string $method = Saloon::POST;

    public function __construct(Application $application)
    {
        parent::__construct($application);
    }

    protected function castToDto(SaloonResponse $response): EstimateOfferApplicationResponse
    {
        return EstimateOfferApplicationResponse::fromSaloon($response);
    }

    public function defaultHeaders(): array
    {
        return [
            'Content-Type' => 'application/json',
            'api-key' => $this->credentials->apiKey,
        ];
    }

    public function defineEndpoint(): string
    {
        return 'estimate';
    }

    public function payload(): array
    {
        return EstimateOffer::fromApplication($this->application)
            ->withPartnerCode($this->credentials->partnerCode)
            ->withBrokerCode($this->credentials->brokerCode)
            ->toArray();
    }
}
