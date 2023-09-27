<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\SocietyOne\Requests;

use App\Lenders\Integrations\SocietyOne\Connectors\SocietyOneConnector;
use App\Lenders\Requests\TestCredentialsRequest as BaseTestCredentialsRequest;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Traits\Body\HasJsonBody;

class TestCredentialsRequest extends BaseTestCredentialsRequest implements HasBody
{
    use HasJsonBody;

    protected ?string $connector = SocietyOneConnector::class;

    protected Method $method = Method::POST;

    public function resolveEndpoint(): string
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

    protected function defaultBody(): array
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
