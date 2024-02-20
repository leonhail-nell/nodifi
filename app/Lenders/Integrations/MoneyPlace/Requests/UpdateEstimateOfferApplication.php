<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\MoneyPlace\Requests;

use App\Lenders\Contracts\ShouldTraceRequest;
use App\Lenders\Integrations\MoneyPlace\Connectors\MoneyPlaceConnector;
use App\Lenders\Integrations\MoneyPlace\DataTransferObjects\Response\UpdateEstimateOfferApplication as UpdateEstimateOfferApplicationResponse;
use App\Lenders\Integrations\MoneyPlace\DataTransferObjects\UpdateEstimateOffer;
use App\Lenders\Requests\LenderRequest;
use App\Models\Application\LenderSubmission;
use Saloon\Contracts\Body\HasBody;
use Saloon\Contracts\Response;
use Saloon\Enums\Method;
use Saloon\Traits\Body\HasJsonBody;

final class UpdateEstimateOfferApplication extends LenderRequest implements ShouldTraceRequest, HasBody
{
    use HasJsonBody;

    protected ?string $connector = MoneyPlaceConnector::class;

    protected Method $method = Method::POST;

    public function __construct(
        LenderSubmission $submission,
        protected string $moneyApplicationId,
    ) {
        parent::__construct($submission);
    }

    public function createDtoFromResponse(Response $response): mixed
    {
        return UpdateEstimateOfferApplicationResponse::fromSaloon($response);
    }

    public function defaultHeaders(): array
    {
        return [
            'api-key' => config('services.money-place.api-key'),
        ];
    }

    public function resolveEndpoint(): string
    {
        return 'estimate/update';
    }

    protected function defaultBody(): array
    {
        return UpdateEstimateOffer::fromApplication($this->application)
            ->withPartnerCode(config('services.money-place.partner-code'))
            ->withId($this->moneyApplicationId)
            ->toArray();
    }
}
