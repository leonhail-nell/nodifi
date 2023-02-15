<?php

namespace App\Nodifi\Enum\Values\Lookups;

use App\Nodifi\Enum\Enum;
use App\Nodifi\Enum\Values\Value;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

abstract class Lookup extends Value
{
    protected static Collection $source;

    protected static function source(): string
    {
        return Str::snake(class_basename(static::class));
    }

    protected static function definitions(): Collection
    {
        $source = static::source();

        $path = explode('\\', static::class);
        $lender = $path[count($path) - 2];

        // TODO replace with match
        if ($lender == 'Lookups') {
            $lender = $path[count($path) - 4];
        }

        static::$source = collect(
            data_get(require resource_path("files/lookup/lenders/{$lender}/enum.php"), $source)
        );

        return static::$source->values()->combine(static::$source->values())->filter();
    }

    public static function fromNodifi($enum = null)
    {
        if (blank($enum)) {
            return;
        }

        if ($enum instanceof Enum) {
            $enum = $enum->label;
        }

        static::definitions();

        return static::tryFrom(static::$source->get($enum));
    }
}
