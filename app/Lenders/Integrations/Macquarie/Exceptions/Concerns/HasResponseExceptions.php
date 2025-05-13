<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\Exceptions\Concerns;

use Saloon\Http\Response;

trait HasResponseExceptions
{
    protected static function fromResponse(string $message, ?Response $response): self
    {
        if (is_null($response)) {
            return new self("{$message}. No response received.");
        }

        return new static(vsprintf('%s: `%s` - %s[%s]', [
            $message,
            $response->status(),
            $response->json('status') !== $response->status() ? sprintf('%s ', $response->json('status') ?: 'Status not provided') : '',
            $response->json('errors')[0]['code'] ?: $response->json('errors')[0]['code'] ?: json_encode($response->json('errors')) ?: ['submission' => ['Additional context not available']],
            $response->json('errors')[0]['label'] ?: $response->json('errors')[0]['label'] ?: json_encode($response->json('errors')) ?: ['submission' => ['Additional context not available']],
            $response->json('errors')[0]['message'] ?: $response->json('errors')[0]['message'] ?: json_encode($response->json('errors')) ?: ['submission' => ['Additional context not available']],
        ]));
    }
}
