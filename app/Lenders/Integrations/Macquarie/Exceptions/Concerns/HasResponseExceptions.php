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

        if (blank($message)) {
            $message = $response->json('errors.0.message');
        }

        $code = $response->json('errors.0.code') ?: 'N/A';
        $label = $response->json('errors.0.label') ?: 'N/A';

        return new static(vsprintf('%s: `%s` - %s. %s', [
            $message,
            $response->status(),
            $response->json('status') !== $response->status() ? sprintf('%s ', $response->json('status') ?: 'Status not provided') : '',
            blank($code) && blank($label) ? json_encode($response->json('errors')) : sprintf('Code: %s, Label: %s', $code, $label),
        ]));
    }
}
