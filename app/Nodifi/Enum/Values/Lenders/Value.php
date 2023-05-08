<?php

namespace App\Nodifi\Enum\Values\Lenders;

use App\Nodifi\Enum\Values\Value as BaseValue;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

abstract class Value extends BaseValue
{
    protected static function source(): string
    {
        return Str::snake(class_basename(static::class));
    }

    protected static function definitions(): Collection
    {
        $source = static::source();

        $path = explode('\\', static::class);
        $lender = Str::snake($path[count($path) - 2]);

        return collect(config("values.lenders.{$lender}.{$source}"))
            ->mapWithKeys(fn ($value) => [$value => $value]);
    }
}
