<?php

declare(strict_types=1);

namespace App\Gateways\Salesforce\Fake\Responses;

use App\Gateways\Contracts\MockResponseInterface;

class UnhandledRequestResponse extends SalesforceResponse implements MockResponseInterface
{
    protected int $priority = 500;

    protected int $status = 400;

    public function data(): array
    {
        return [
            'error' => 'invalid_request',
            'error_description' => 'No mock pattern found for this request. Mock gateway is active and all requests must be handled.',
            // Include required fields with placeholder values to prevent TypeErrors
            'access_token' => 'MOCK_ERROR_TOKEN',
            'instance_url' => 'https://mock-error.salesforce.test',
            'id' => 'mock-error-id',
            'token_type' => 'Bearer',
            'issued_at' => (string) (time() * 1000),
            'signature' => 'mockErrorSignature',
        ];
    }

    public function shouldHandle(): bool
    {
        return true;
    }
}
