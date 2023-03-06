<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Plenti\Requests;

use App\Nodifi\Lenders\Connectors\PlentiConnector;
use App\Nodifi\Lenders\Requests\TestCredentialsRequest as BaseTestCredentialsRequest;
use Sammyjo20\Saloon\Constants\Saloon;
use Sammyjo20\Saloon\Traits\Plugins\HasJsonBody;

class TestPersonalCredentialsRequest extends BaseTestCredentialsRequest
{
    use HasJsonBody;

    protected ?string $connector = PlentiConnector::class;

    protected ?string $method = Saloon::POST;

    public function defineEndpoint(): string
    {
        return '/FinanceQuote/application/quote';
    }

    public function defaultHeaders(): array
    {
        return [
            'partnerId' => $this->credentials->partnerId,
        ];
    }

    public function defaultData(): array
    {
        return [
            'experience' => 'Standard',
            'platform' => 'Retail',
            'loan' => [
                'amount' => 10000,
                'purpose' => 'DebtConsolidation',
                'securedLoan' => false,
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
        ];
    }
}
