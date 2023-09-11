<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\MoneyPlace\Requests;

use App\Lenders\Contracts\ShouldTraceRequest;
use App\Lenders\Credentials\Credentials;
use App\Lenders\Integrations\MoneyPlace\Connectors\MoneyPlaceConnector;
use App\Lenders\Integrations\MoneyPlace\DataTransferObjects\EstimateOffer;
use App\Lenders\Integrations\MoneyPlace\DataTransferObjects\Response\EstimateOfferApplication as EstimateOfferApplicationResponse;
use App\Lenders\Requests\AuthenticatedLenderRequest;
use Sammyjo20\Saloon\Constants\Saloon;
use Sammyjo20\Saloon\Http\SaloonResponse;
use Sammyjo20\Saloon\Traits\Plugins\CastsToDto;
use Sammyjo20\Saloon\Traits\Plugins\HasJsonBody;

final class EstimateOfferApplication extends AuthenticatedLenderRequest implements ShouldTraceRequest
{
    use CastsToDto;
    use HasJsonBody;

    protected ?string $connector = MoneyPlaceConnector::class;

    /** @var \App\Lenders\Integrations\MoneyPlace\Credentials\MoneyPlace */
    protected Credentials $credentials;

    protected ?string $method = Saloon::POST;

    protected function castToDto(SaloonResponse $response): EstimateOfferApplicationResponse
    {
        return EstimateOfferApplicationResponse::fromSaloon($response);
    }

    public function defaultHeaders(): array
    {
        return [
            'api-key' => config('services.money-place.api-key'),
        ];
    }

    public function defineEndpoint(): string
    {
        return 'estimate';
    }

    public function payload(): array
    {
        return EstimateOffer::fromApplication($this->application)
            ->withPartnerCode(config('services.money-place.partner-code'))
            ->withBrokerCode($this->credentials->brokerCode)
            ->toArray();
    }
}
