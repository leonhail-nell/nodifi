<?php

declare(strict_types=1);

namespace App\Gateways\Salesforce\Fake\Responses;

class CreateSuccessResponse extends SalesforceResponse
{
    protected int $priority = 50;

    public function shouldhandle(): bool
    {
        if (! $this->isCreateRequest()) {
            return false;
        }

        $body = $this->getRequestBody();

        // Handle success cases - default to success unless explicitly an error case
        return ! isset($body['Email'])
            || ! str_contains($body['Email'], 'error@test.com');
    }

    public function data(): array
    {
        return [
            'id' => $this->generateId(),
            'success' => true,
            'errors' => [],
        ];
    }
}
