<?php

declare(strict_types=1);

namespace App\Lenders\SocietyOne\Credentials;

use App\Nodifi\Lenders\Credentials\Testers\CredentialTester;
use Illuminate\Support\Facades\Http;

class SocietyOneCredentialTester extends CredentialTester
{
    public function test(): bool
    {
        return Http::withHeaders([
            'x-aggregator-id' => $this->credentials->aggregatorId,
            'x-broker-id' => $this->credentials->brokerId,
            'x-api-key' => $this->credentials->apiKey,
        ])->post(
            $this->url(),
            $this->payload()
        )->ok();
    }

    private function url()
    {
        return vsprintf('%s/%s', [
            config('services.society-one.url'),
            'get-rate-estimate',
        ]);
    }

    private function payload()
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
