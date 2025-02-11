<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\Exceptions\Concerns;

use App\Lenders\Exceptions\Concerns\HasNoResponse;
use Saloon\Http\Response;

trait HasResponseExceptions
{
    use HasNoResponse;

    protected static function fromResponse(string $message, ?Response $response): self
    {
        if (is_null($response)) {
            return static::noResponse($message);
        }

        return new self(vsprintf('%s: `%s` - %s[%s]', [
            $message,
            $response->status(),
            $response->json('status') !== $response->status() ? sprintf('%s ', $response->json('status') ?: 'Status not provided') : '',
            $response->json('description') ?: $response->json('title') ?: $response->json('errors') ?: 'Additional context not available',
        ]));
    }
}
