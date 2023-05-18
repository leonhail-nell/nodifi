<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\MoneyPlace\Requests;

use App\Lenders\Integrations\MoneyPlace\Connectors\MoneyPlaceConnector;
use App\Lenders\Integrations\MoneyPlace\DataTransferObjects\Response\EstimateQuoteApplication as EstimateQuoteApplicationResponse;
use App\Lenders\Requests\SubmitApplicationRequest;
use App\Models\Application\Application;
use Sammyjo20\Saloon\Constants\Saloon;
use Sammyjo20\Saloon\Http\SaloonResponse;
use Sammyjo20\Saloon\Traits\Plugins\CastsToDto;
use Sammyjo20\Saloon\Traits\Plugins\HasJsonBody;

final class EstimateQuoteApplication extends SubmitApplicationRequest
{
    use CastsToDto;
    use HasJsonBody;

    protected ?string $connector = MoneyPlaceConnector::class;

    protected ?string $method = Saloon::POST;

    public function __construct(Application $application)
    {
        parent::__construct($application);
    }

    protected function castToDto(SaloonResponse $response): EstimateQuoteApplicationResponse
    {
        return EstimateQuoteApplicationResponse::fromSaloon($response);
    }

    public function defaultHeaders(): array
    {
        return [
            'api-key' => $this->credentials->apiKey,
        ];
    }

    public function defineEndpoint(): string
    {
        return 'estimate';
    }

    public function payload(): array
    {
        return [];
    }
}
