<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\MoneyPlace\Requests;

use App\Lenders\Contracts\ShouldTraceRequest;
use App\Lenders\Credentials\Credentials;
use App\Lenders\Integrations\MoneyPlace\Connectors\MoneyPlaceConnector;
use App\Lenders\Integrations\MoneyPlace\Credentials\MoneyPlace;
use App\Lenders\Integrations\MoneyPlace\DataTransferObjects\EstimateOffer;
use App\Lenders\Integrations\MoneyPlace\DataTransferObjects\Response\EstimateOfferApplication as EstimateOfferApplicationResponse;
use App\Lenders\Requests\AuthenticatedLenderRequest;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;

final class EstimateOfferApplication extends AuthenticatedLenderRequest implements HasBody, ShouldTraceRequest
{
    use HasJsonBody;

    protected ?string $connector = MoneyPlaceConnector::class;

    /** @var MoneyPlace */
    protected Credentials $credentials;

    protected Method $method = Method::POST;

    public function createDtoFromResponse(Response $response): mixed
    {
        return EstimateOfferApplicationResponse::fromSaloon($response);
    }

    public function defaultHeaders(): array
    {
        return [
            'api-key' => config('services.money-place.api-key'),
        ];
    }

    public function resolveEndpoint(): string
    {
        return 'estimate';
    }

    protected function defaultBody(): array
    {
        return EstimateOffer::fromApplication($this->application)
            ->withPartnerCode(config('services.money-place.partner-code'))
            ->withBrokerCode($this->credentials->brokerCode)
            ->toArray();
    }
}
