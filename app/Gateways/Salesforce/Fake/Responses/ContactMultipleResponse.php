<?php

declare(strict_types=1);

namespace App\Gateways\Salesforce\Fake\Responses;

use Faker\Generator;
use Illuminate\Support\Str;
use Saloon\Http\PendingRequest;

class ContactMultipleResponse extends SalesforceResponse
{
    protected int $priority = 150;

    public function __construct(
        Generator $faker,
        ?PendingRequest $request = null,
        private int $count = 3,
    ) {
        parent::__construct($faker, $request);
    }

    public function shouldHandle(): bool
    {
        if (! $this->isQueryRequest()) {
            return false;
        }

        $query = $this->getQueryFromRequest();

        if (! $query->contains('FROM Contact')) {
            return false;
        }

        // Match multiple results pattern
        return $query->contains("LIKE '%")
            && ! $query->between('%', '%')->contains(' ')
            && ! $query->contains('%NonExistent%')
            && ! $query->contains('%Error500%');
    }

    public function data(): array
    {
        $fingerprint = sha1($this->getQueryFromRequest()->value());

        $this->faker->seed(crc32("{$fingerprint}|contact|multiple|{$this->count}"));

        return [
            'totalSize' => $this->count,
            'done' => true,
            'records' => collect()->times($this->count)->map(function (int $i) {
                $id = $this->generateId();
                $firstName = $this->getQueryFromRequest()->between('%', '%')->before(' ')->value();
                $lastName = $this->faker->lastName();

                return [
                    'attributes' => [
                        'type' => 'Contact',
                        'url' => '/services/data/v51.0/sobjects/Contact/'.$id,
                    ],
                    'Id' => $id,
                    'Email' => vsprintf('%s.%s@%s', [
                        strtolower($firstName),
                        strtolower($lastName),
                        $this->faker->safeEmailDomain(),
                    ]),
                    'FirstName' => Str::of($firstName)->title()->value(),
                    'LastName' => $lastName,
                    'Phone' => $this->faker->e164PhoneNumber(),
                    'MobilePhone' => $this->faker->e164PhoneNumber(),
                    'MyCRMID__c' => 'MOCK_CRM_'.$this->faker->numberBetween(1000, 9999),
                    'NodifiID__c' => 'MOCK_NODIFI_'.$this->faker->numberBetween(1000, 9999),
                ];
            })->all(),
        ];
    }
}
