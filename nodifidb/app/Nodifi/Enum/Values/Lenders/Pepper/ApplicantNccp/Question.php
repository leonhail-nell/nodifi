<?php

namespace App\Nodifi\Enum\Values\Lenders\Pepper\ApplicantNccp;

use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Spatie\Enum\Enum;

abstract class Question extends Enum
{
    protected static function definitions(): Collection
    {
        $source = static::source();

        $path = explode('\\', static::class);
        $lender = Str::snake($path[count($path) - 3]);
        $subFolder = Str::snake($path[count($path) - 2]);

        return collect(config("values.lenders.{$lender}.{$subFolder}.{$source}"))
            ->mapWithKeys(fn ($value) => [$value => $value]);
    }
}
