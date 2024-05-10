<?php

declare(strict_types=1);

namespace App\Enums\Concerns;

use Spatie\LaravelData\Optional;

trait TriesFromNull
{
    public static function tryFromNull(Optional|string|int|null $value): ?static
    {
        if (is_null($value) || $value instanceof Optional) {
            return null;
        }

        return static::tryFrom($value);
    }
}
