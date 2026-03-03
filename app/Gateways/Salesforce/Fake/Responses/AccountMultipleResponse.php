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
        $fingerprint = sha1($this->getQueryFromRequest()->value());
        $baseSeed = crc32("{$fingerprint}|account|multiple|{$this->count}");

        $records = collect()->times($this->count)->map(function (int $i) use ($baseSeed) {
            // Re-seed before each record to ensure determinism regardless of
            // any external mt_rand() calls between iterations.
            $this->faker->seed($baseSeed + $i);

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
        })->toArray();

        // Restore the registry seed so subsequent faker calls in the same
        // execution cycle are not polluted by our internal re-seeding.
        $this->restoreSeed();

        return [
            'totalSize' => $this->count,
            'done' => true,
            'records' => $records,
        ];
    }
}
