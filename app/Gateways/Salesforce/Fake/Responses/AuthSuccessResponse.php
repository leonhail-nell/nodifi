<?php

declare(strict_types=1);

namespace App\Gateways\Salesforce\Fake\Responses;

class AuthSuccessResponse extends SalesforceResponse
{
    protected int $priority = 50;

    public function shouldHandle(): bool
    {
        if (! $this->isAuthRequest()) {
            return false;
        }

        $username = $this->getRequestBody()['username'] ?? '';

        // Handle success cases - default to success unless explicitly another case
        return ! str_contains($username, 'test@expired.com')
            && ! str_contains($username, 'test@invalid.com')
            && ! str_contains($username, 'unmatched@unknown.com');
    }

    public function data(): array
    {
        return [
            'access_token' => 'MOCK_ACCESS_TOKEN_'.time(),
            'instance_url' => 'https://mock.salesforce.com',
            'id' => 'https://test.salesforce.com/id/00D920000027wkTEAQ/0059200000AvOPgAAN',
            'token_type' => 'Bearer',
            'issued_at' => (string) (time() * 1000),
            'signature' => 'mockSignature123',
        ];
    }
}
