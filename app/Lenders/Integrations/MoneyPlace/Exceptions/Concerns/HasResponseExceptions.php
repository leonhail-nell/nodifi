<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\MoneyPlace\Exceptions\Concerns;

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

        return new self([
            'message' => vsprintf('%s: `%s` - %s', [
                $message,
                $response->status(),
                $response->json('status') !== $response->status() ? sprintf('%s ', $response->json('status') ?: 'Status not provided') : '',
            ]),
            'errors' => $response->json('errors') ?: ['submission' => ['Additional context not available']],
        ]);
    }
}
