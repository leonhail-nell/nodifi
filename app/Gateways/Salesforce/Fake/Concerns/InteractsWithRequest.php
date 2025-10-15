<?php

declare(strict_types=1);

namespace App\Gateways\Salesforce\Fake\Concerns;

use Illuminate\Support\Str;
use Illuminate\Support\Stringable;

trait InteractsWithRequest
{
    /**
     * Helper method to extract query string from request.
     */
    protected function getQueryFromRequest(): Stringable
    {
        $query = '';
        $requestInstance = $this->request?->getRequest();

        // Try to get query from request instance first
        if (! is_null($requestInstance) && method_exists($requestInstance, 'resolveQuery')) {
            $queryData = $requestInstance->resolveQuery();
            $query = $queryData['q'] ?? '';
        } else {
            // Fallback to query parameters
            $query = $this->request?->query()->get('q', '');
        }

        return Str::of($query);
    }

    /**
     * Helper method to get request body data.
     */
    protected function getRequestBody(): array
    {
        return $this->request?->body()?->all() ?? [];
    }
}
