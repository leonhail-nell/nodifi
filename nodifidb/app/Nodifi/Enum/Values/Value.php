<?php

namespace App\Nodifi\Enum\Values;

use App\Nodifi\Enum\Enum;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

abstract class Value extends Enum
{
    protected static function source(): string
    {
        return Str::snake(
            Str::plural(class_basename(static::class))
        );
    }

    protected static function definitions(): Collection
    {
        $source = static::source();

        return collect(config("values.{$source}"))
            ->mapWithKeys(fn ($value) => [$value => $value]);
    }
}
