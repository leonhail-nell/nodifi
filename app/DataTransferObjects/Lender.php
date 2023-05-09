<?php

declare(strict_types=1);

namespace App\DataTransferObjects;

use Spatie\DataTransferObject\DataTransferObject;

abstract class Lender extends DataTransferObject
{
    public static function fromDatabase(?string $value = null): static
    {
        return static::fromArray(json_decode($value ?: '', associative: true) ?: []);
    }

    public static function fromArray(?array $value = []): static
    {
        return new static($value);
    }
}
