<?php

declare(strict_types=1);

namespace App\Gateways\Salesforce\Fake\Responses;

class UnknownErrorResponse extends SalesforceResponse
{
    protected int $priority = 0;

    protected int $status = 500;

    public function shouldHandle(): bool
    {
        // This is a fallback response - it never handles specifically
        // It should only be used when no other response matches
        return false;
    }

    public function data(): array
    {
        return [
            'error' => 'Unknown error',
        ];
    }
}
