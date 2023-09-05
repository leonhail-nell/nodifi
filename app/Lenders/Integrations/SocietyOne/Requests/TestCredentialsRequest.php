<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\SocietyOne\Requests;

use App\Lenders\Integrations\SocietyOne\Connectors\SocietyOneConnector;
use App\Lenders\Requests\TestCredentialsRequest as BaseTestCredentialsRequest;
use Sammyjo20\Saloon\Constants\Saloon;
use Sammyjo20\Saloon\Traits\Plugins\HasJsonBody;

class TestCredentialsRequest extends BaseTestCredentialsRequest
{
    use HasJsonBody;

    protected ?string $connector = SocietyOneConnector::class;

    protected ?string $method = Saloon::POST;

    public function defineEndpoint(): string
    {
        return '/get-rate-estimate';
    }

    public function defaultHeaders(): array
    {
        return [
            'x-aggregator-id' => $this->credentials->aggregatorId,
            'x-broker-id' => $this->credentials->brokerId,
            'x-api-key' => $this->credentials->apiKey,
        ];
    }

    public function defaultData(): array
    {
        return [
            'loan' => [
                'amount' => 30000,
                'purpose' => 'Other purposes',
                'term' => 3,
                'repaymentFrequency' => 'Monthly',
                'brokerServiceFee' => 15000,
            ],
            'applicant' => [
                'creditScore' => 700,
                'relationshipStatus' => 'Single',
            ],
            'residential' => [
                'residenceType' => 'Renting',
                'timeAtAddressMonths' => 247,
                'timeAtAddressYears' => 21,
            ],
            'employment' => [
                'occupation' => 'Manager',
                'currentEmploymentTimeYears' => 6,
                'currentEmploymentTimeMonths' => 70,
            ],
        ];
    }
}
