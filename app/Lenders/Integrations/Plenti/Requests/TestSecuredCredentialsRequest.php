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
            'loan' => [
                'amount' => 10000,
                'purpose' => 'Car',
                'securedLoan' => true,
            ],
            'applicant' => [
                'creditScore' => 995,
                'dateOfBirth' => '2023-02-21',
                'maritalStatus' => 'Single',
            ],
            'finances' => [
                'employment' => 'FullTime',
                'income' => 85000,
                'numberOfDependants' => 2,
            ],
            'housing' => [
                'ownershipStatus' => 'OwnAHomeWithMortgage',
            ],
            'extraFields' => [
                'modelYear' => 2019,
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
