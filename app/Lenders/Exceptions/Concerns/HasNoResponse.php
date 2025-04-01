<?php

declare(strict_types=1);

namespace App\Lenders\Exceptions\Concerns;

trait HasNoResponse
{
    public static function noResponse(string $message): self
    {
        return new self(["{$message}. No response received."]);
    }
}
