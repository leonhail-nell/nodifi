<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\MoneyPlace\Exceptions\Concerns;

use Saloon\Contracts\Response;

trait HasResponseExceptions
{
    protected static function fromResponse(string $message, Response $response): static
    {
        return new static(vsprintf('%s: `%s` - %s[%s]', [
            $message,
            $response->status(),
            $response->json('status') !== $response->status() ? sprintf('%s ', $response->json('status') ?: 'Status not provided') : '',
            $response->json('description') ?: $response->json('title') ?: json_encode($response->json('errors')) ?: 'Additional context not available',
        ]));
    }
}
