<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\MoneyPlace\Requests;

use App\Lenders\Integrations\MoneyPlace\Connectors\MoneyPlaceConnector;
use App\Lenders\Integrations\MoneyPlace\DataTransferObjects\SubmitApplication;
use App\Lenders\Requests\SubmitApplicationRequest as BaseSubmitApplicationRequest;
use App\Models\Application\Application;
use Sammyjo20\Saloon\Constants\Saloon;
use Sammyjo20\Saloon\Traits\Plugins\HasJsonBody;

final class SubmitApplicationRequest extends BaseSubmitApplicationRequest
{
    use HasJsonBody;

    protected ?string $connector = MoneyPlaceConnector::class;

    protected ?string $method = Saloon::POST;

    public function __construct(
        Application $application,
        private string $estimateOfferId
    ) {
        $this->estimateOfferId = $estimateOfferId;
        parent::__construct($application);
    }

    public function defaultHeaders(): array
    {
        return [
            'api-key' => config('services.money-place.api-key'),
        ];
    }

    public function defineEndpoint(): string
    {
        return 'application';
    }

    public function payload(): array
    {
        return SubmitApplication::fromApplication($this->application)
            ->withPartnerCode(config('services.money-place.partner-code'))
            ->withId($this->estimateOfferId)
            ->toArray();
    }
}
