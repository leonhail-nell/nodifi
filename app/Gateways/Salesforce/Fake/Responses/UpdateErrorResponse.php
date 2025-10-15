<?php

declare(strict_types=1);

namespace App\Gateways\Salesforce\Fake\Responses;

class UpdateErrorResponse extends SalesforceResponse
{
    protected int $priority = 200;

    protected int $status = 404;

    public function shouldHandle(): bool
    {
        if (! $this->isUpdateRequest()) {
            return false;
        }

        return str_contains($this->request?->getUrl() ?: '', '/error-record-id/');
    }

    public function data(): array
    {
        return [
            'error' => 'NOT_FOUND',
            'error_description' => 'Record not found',
        ];
    }
}
