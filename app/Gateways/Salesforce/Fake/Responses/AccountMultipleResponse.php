<?php

declare(strict_types=1);

namespace App\Gateways\Salesforce\Fake\Responses;

use Faker\Generator;
use Saloon\Http\PendingRequest;

class AccountMultipleResponse extends SalesforceResponse
{
    protected int $priority = 150;

    public function __construct(
        Generator $faker,
        ?PendingRequest $request = null,
        private int $count = 2,
    ) {
        parent::__construct($faker, $request);
    }

    public function shouldHandle(): bool
    {
        if (! $this->isQueryRequest()) {
            return false;
        }

        $query = $this->getQueryFromRequest();

        if (! $query->contains('FROM Account')) {
            return false;
        }

        return ! $query->between('%', '%')->contains(' ');
    }

    public function data(): array
    {
        return [
            'totalSize' => $this->count,
            'done' => true,
            'records' => collect()->times($this->count)->map(function ($i) {
                $id = $this->generateId();

                return [
                    'attributes' => [
                        'type' => 'Account',
                        'url' => '/services/data/v51.0/sobjects/Account/'.$id,
                    ],
                    'Id' => $id,
                    'Name' => $this->faker->company(),
                    'NodifiID__c' => 'MOCK_NODIFI_ACCOUNT_'.$this->faker->numberBetween(1000, 9999),
                ];
            })->toArray(),
        ];
    }
}
