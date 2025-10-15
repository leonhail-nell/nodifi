<?php

declare(strict_types=1);

namespace App\Gateways\Salesforce\Fake\Responses;

class InternalServerErrorResponse extends SalesforceResponse
{
    protected int $priority = 200;

    protected int $status = 500;

    public function shouldHandle(): bool
    {
        if (! $this->isQueryRequest()) {
            return false;
        }

        // Handle Error500 pattern for any entity type
        return $this->getQueryFromRequest()->contains("LIKE '%Error500%'");
    }

    public function data(): array
    {
        return [
            'error' => 'INTERNAL_SERVER_ERROR',
            'error_description' => 'An internal server error occurred',
        ];
    }
}
