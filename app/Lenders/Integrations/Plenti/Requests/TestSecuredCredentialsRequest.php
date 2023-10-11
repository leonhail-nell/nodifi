<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Plenti\Requests;

use App\Lenders\Integrations\Plenti\Connectors\PlentiConnector;
use App\Lenders\Requests\TestCredentialsRequest as BaseTestCredentialsRequest;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Traits\Body\HasJsonBody;
use Saloon\Traits\Plugins\HasTimeout;

class TestSecuredCredentialsRequest extends BaseTestCredentialsRequest implements HasBody
{
    use HasJsonBody;
    use HasTimeout;

    protected ?string $connector = PlentiConnector::class;

    protected Method $method = Method::POST;

    protected int $requestTimeout = 120;

    public function resolveEndpoint(): string
    {
        return '/FinanceQuote/application/quote';
    }

    public function defaultHeaders(): array
    {
        return [
            'partnerId' => $this->credentials->partnerId,
        ];
    }

    protected function defaultBody(): array
    {
        return [
            'experience' => 'Standard',
            'platform' => 'Warehouse',
            'applicant' => [
                'creditScore' => 995,
            ],
            'loan' => [
                'amount' => 10000,
                'purpose' => 'Car',
                'securedLoan' => true,
            ],
            'employment' => [
                [
                    'employment' => 'FullTime',
                    'years' => 10,
                    'months' => 2,
                    'isCurrent' => true,
                ],
            ],
            'housing' => [
                'ownershipStatus' => 'OwnAHomeWithMortgage',
            ],
            'extraFields' => [
                'modelYear' => date('Y'), // If we hardcode a year, eventually year will be incompatible with 'New'
                'vehicleCondition' => 'New',
                'vehicleDeposit' => 1000,
                'vehicleAddon' => 2000,
                'vehicleComprehensiveInsurance' => 1000,
                'vehiclePurchasePrice' => 33000,
                'brokerage' => 990,
            ],
        ];
    }
}
