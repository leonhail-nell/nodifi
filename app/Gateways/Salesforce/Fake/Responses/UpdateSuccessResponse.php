<?php

declare(strict_types=1);

namespace App\Gateways\Salesforce\Fake\Responses;

class UpdateSuccessResponse extends SalesforceResponse
{
    protected int $priority = 50;

    public function shouldHandle(): bool
    {
        if (! $this->isUpdateRequest()) {
            return false;
        }

        // Handle success cases - default to success unless explicitly an error case
        return ! str_contains($this->request?->getUrl() ?: '', '/error-record-id/');
    }

    public function data(): array
    {
        return [
            'success' => true,
            'errors' => [],
        ];
    }
}
