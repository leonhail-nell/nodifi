<?php

declare(strict_types=1);

namespace App\Gateways\Salesforce\Fake\Responses;

class AccountSingleResponse extends SalesforceResponse
{
    public function shouldHandle(): bool
    {
        if (! $this->isQueryRequest()) {
            return false;
        }

        $query = $this->getQueryFromRequest();

        if (! $query->contains('FROM Account')) {
            return false;
        }

        // Default case (not multiple or empty)
        return $query->between('%', '%')->contains(' ');
    }

    public function data(): array
    {
        $id = $this->generateId();

        return [
            'totalSize' => 1,
            'done' => true,
            'records' => [
                [
                    'attributes' => [
                        'type' => 'Account',
                        'url' => '/services/data/v51.0/sobjects/Account/'.$id,
                    ],
                    'Id' => $id,
                    'Name' => $this->getQueryFromRequest()->between('%', '%')->squish(),
                    'NodifiID__c' => 'MOCK_NODIFI_ACCOUNT_'.$this->faker->numberBetween(1000, 9999),
                ],
            ],
        ];
    }
}
