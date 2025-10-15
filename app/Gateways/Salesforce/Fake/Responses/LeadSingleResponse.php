<?php

declare(strict_types=1);

namespace App\Gateways\Salesforce\Fake\Responses;

class LeadSingleResponse extends SalesforceResponse
{
    protected int $priority = 100;

    public function shouldHandle(): bool
    {
        if (! $this->isQueryRequest()) {
            return false;
        }

        $query = $this->getQueryFromRequest();

        if (! $query->contains('FROM Lead')) {
            return false;
        }

        // Handle default lead query (not the empty case)
        return ! $query->contains("LIKE '%NonExistent%'");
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
                        'type' => 'Lead',
                        'url' => '/services/data/v51.0/sobjects/Lead/'.$id,
                    ],
                    'Id' => $id,
                    'Email' => 'lead@example.com',
                    'FirstName' => 'Test',
                    'LastName' => 'Lead',
                    'Company' => 'Test Company',
                ],
            ],
        ];
    }
}
