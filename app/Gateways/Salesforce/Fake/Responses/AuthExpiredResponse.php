<?php

declare(strict_types=1);

namespace App\Gateways\Salesforce\Fake\Responses;

class AuthExpiredResponse extends SalesforceResponse
{
    public int $status = 400;

    public int $priority = 200;

    public function shouldHandle(): bool
    {
        if (! $this->isAuthRequest()) {
            return false;
        }

        return str_contains($this->getRequestBody()['username'] ?? '', 'test@expired.com');
    }

    public function data(): array
    {
        return [
            'error' => 'invalid_grant',
            'error_description' => 'authentication failure',
        ];
    }
}
