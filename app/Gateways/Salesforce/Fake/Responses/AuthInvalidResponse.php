<?php

declare(strict_types=1);

namespace App\Gateways\Salesforce\Fake\Responses;

class AuthInvalidResponse extends SalesforceResponse
{
    public function shouldHandle(): bool
    {
        if (! $this->isAuthRequest()) {
            return false;
        }

        return str_contains($this->getRequestBody()['username'] ?? '', 'test@invalid.com');
    }

    public function data(): array
    {
        return [
            'error' => 'invalid_grant',
            'error_description' => 'invalid username, password, security token; or user locked out',
        ];
    }
}
