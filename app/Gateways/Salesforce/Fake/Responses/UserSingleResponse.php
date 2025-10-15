<?php

declare(strict_types=1);

namespace App\Gateways\Salesforce\Fake\Responses;

class UserSingleResponse extends SalesforceResponse
{
    protected int $priority = 100;

    public function shouldHandle(): bool
    {
        if (! $this->isQueryRequest()) {
            return false;
        }

        $query = $this->getQueryFromRequest();

        if (! $query->contains('FROM User')) {
            return false;
        }

        // Handle default user query (not the empty case)
        return ! $query->contains("Email = 'nouser@test.com'");
    }

    public function data(): array
    {
        $id = $this->generateId();

        $email = $this->getQueryFromRequest()->between("Email = '", "'")->value();

        return [
            'totalSize' => 1,
            'done' => true,
            'records' => [
                [
                    'attributes' => [
                        'type' => 'User',
                        'url' => '/services/data/v51.0/sobjects/User/'.$id,
                    ],
                    'Id' => $id,
                    'Email' => $email,
                    'FirstName' => $this->faker->firstName(),
                    'LastName' => $this->faker->lastName(),
                    'Username' => $email,
                    'NodifiUserId__c' => 'MOCK_NODIFI_USER_'.$this->faker->numberBetween(100, 999),
                ],
            ],
        ];
    }
}
