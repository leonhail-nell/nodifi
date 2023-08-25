<?php

declare(strict_types=1);

namespace App\Data;

use Spatie\LaravelData\Data as LaravelData;

abstract class Data extends LaravelData
{
    public static function tryFrom(mixed $value): ?self
    {
        return is_null($value) ? null : static::from($value);
    }
}
