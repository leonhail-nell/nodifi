<?php

declare(strict_types=1);

namespace App\Gateways\Salesforce\Fake\Responses;

class EmptyResultsResponse extends SalesforceResponse
{
    protected int $priority = 150;

    public function shouldHandle(): bool
    {
        if (! $this->isQueryRequest()) {
            return false;
        }

        $query = $this->getQueryFromRequest();

        // Handle NonExistent patterns for any entity type
        return $query->contains("LIKE '%NonExistent%'")
            || $query->contains("Email = 'nouser@test.com'");
    }

    public function data(): array
    {
        return [
            'totalSize' => 0,
            'done' => true,
            'records' => [],
        ];
    }
}
