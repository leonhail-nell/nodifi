<?php

declare(strict_types=1);

namespace App\Enums\Concerns;

use Spatie\LaravelData\Optional;

trait TriesFromNull
{
    /**
     * @template TTriesFromNullDefault
     *
     * @param  TTriesFromNullDefault|(\Closure(): TTriesFromNullDefault)  $default
     */
    public static function tryFromNull(Optional|string|int|null $value, $default = null): ?static
    {
        if (is_null($value) || $value instanceof Optional) {
            return value($default);
        }

        return static::tryFrom($value) ?: value($default);
    }
}
