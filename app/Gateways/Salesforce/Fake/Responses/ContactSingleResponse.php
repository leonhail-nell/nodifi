<?php

declare(strict_types=1);

namespace App\Gateways\Salesforce\Fake\Responses;

use Illuminate\Support\Str;

class ContactSingleResponse extends SalesforceResponse
{
    protected int $priority = 100;

    public function shouldHandle(): bool
    {
        if (! $this->isQueryRequest()) {
            return false;
        }

        $query = $this->getQueryFromRequest();

        if (! $query->contains('FROM Contact')) {
            return false;
        }

        // Match single result pattern or default case (not multiple or empty)
        return $query->contains("LIKE '%")
            && $query->between('%', '%')->contains(' ');
    }

    public function data(): array
    {
        $id = $this->generateId();

        $search = Str::of($this->getQueryFromRequest()->value())->between('%', '%')->squish();

        $firstName = $search->before(' ');
        $lastName = $search->contains(' ') ? $search->after(' ') : Str::of($this->faker->lastName());

        return [
            'totalSize' => 1,
            'done' => true,
            'records' => [
                [
                    'attributes' => [
                        'type' => 'Contact',
                        'url' => '/services/data/v51.0/sobjects/Contact/'.$id,
                    ],
                    'Id' => $id,
                    'Email' => vsprintf('%s.%s@%s', [
                        $firstName->lower(),
                        $lastName->lower(),
                        $this->faker->safeEmailDomain(),
                    ]),
                    'FirstName' => $firstName->title(),
                    'LastName' => $lastName,
                    'Phone' => $this->faker->numerify('+614########'),
                    'MobilePhone' => $this->faker->numerify('+614########'),
                    'MyCRMID__c' => 'MOCK_CRM_'.$this->faker->numberBetween(1000, 9999),
                    'NodifiID__c' => 'MOCK_NODIFI_'.$this->faker->numberBetween(1000, 9999),
                    'Owner' => [
                        'NodifiUserId__c' => 'MOCK_USER_'.$this->faker->numberBetween(100, 999),
                    ],
                ],
            ],
        ];
    }
}
