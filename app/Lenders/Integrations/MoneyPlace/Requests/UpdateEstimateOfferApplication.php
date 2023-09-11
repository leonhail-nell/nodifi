<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\MoneyPlace\Requests;

use App\Lenders\Contracts\ShouldTraceRequest;
use App\Lenders\Integrations\MoneyPlace\Connectors\MoneyPlaceConnector;
use App\Lenders\Integrations\MoneyPlace\DataTransferObjects\Response\UpdateEstimateOfferApplication as UpdateEstimateOfferApplicationResponse;
use App\Lenders\Integrations\MoneyPlace\DataTransferObjects\UpdateEstimateOffer;
use App\Lenders\Requests\LenderRequest;
use App\Models\Application\LenderSubmission;
use Sammyjo20\Saloon\Constants\Saloon;
use Sammyjo20\Saloon\Http\SaloonResponse;
use Sammyjo20\Saloon\Traits\Plugins\CastsToDto;
use Sammyjo20\Saloon\Traits\Plugins\HasJsonBody;

final class UpdateEstimateOfferApplication extends LenderRequest implements ShouldTraceRequest
{
    use CastsToDto;
    use HasJsonBody;

    protected ?string $connector = MoneyPlaceConnector::class;

    protected ?string $method = Saloon::POST;

    public function __construct(
        LenderSubmission $submission,
        protected string $moneyApplicationId
    ) {
        parent::__construct($submission);
    }

    protected function castToDto(SaloonResponse $response): UpdateEstimateOfferApplicationResponse
    {
        return UpdateEstimateOfferApplicationResponse::fromSaloon($response);
    }

    public function defaultHeaders(): array
    {
        return [
            'api-key' => config('services.money-place.api-key'),
        ];
    }

    public function defineEndpoint(): string
    {
        return 'estimate/update';
    }

    public function payload(): array
    {
        return UpdateEstimateOffer::fromApplication($this->application)
            ->withPartnerCode(config('services.money-place.partner-code'))
            ->withId($this->moneyApplicationId)
            ->toArray();
    }
}
