<?php

declare(strict_types=1);

namespace App\Gateways\Salesforce\Fake\Concerns;

use Saloon\Enums\Method;

trait IdentifiesRequests
{
    /**
     * Helper method to check if request is an auth request.
     */
    protected function isAuthRequest(): bool
    {
        return str_contains($this->request?->getUrl() ?: '', '/oauth2/token');
    }

    /**
     * Helper method to check if request is a query request.
     */
    protected function isQueryRequest(): bool
    {
        return str_contains($this->request?->getUrl() ?: '', '/query');
    }

    /**
     * Helper method to check if request is a create request.
     */
    protected function isCreateRequest(): bool
    {
        return $this->request?->getMethod() === Method::POST
            && str_contains($this->request->getUrl(), '/sobjects/');
    }

    /**
     * Helper method to check if request is an update request.
     */
    protected function isUpdateRequest(): bool
    {
        return in_array($this->request?->getMethod(), [Method::PATCH, Method::PUT])
            && str_contains($this->request->getUrl(), '/sobjects/');
    }
}
