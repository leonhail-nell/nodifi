<?php

declare(strict_types=1);

namespace App\Gateways\Salesforce\Fake\Responses;

class CreateErrorResponse extends SalesforceResponse
{
    protected int $priority = 200;

    protected int $status = 400;

    public function shouldHandle(): bool
    {
        if (! $this->isCreateRequest()) {
            return false;
        }

        $body = $this->getRequestBody();

        return isset($body['Email'])
            && str_contains($body['Email'], 'error@test.com');
    }

    public function data(): array
    {
        return [
            'error' => 'INVALID_EMAIL',
            'error_description' => 'Invalid email address provided',
        ];
    }
}
