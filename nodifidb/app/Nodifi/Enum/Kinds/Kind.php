<?php

namespace App\Nodifi\Enum\Kinds;

use App\Nodifi\Enum\Enum;
use App\Nodifi\Enum\Kinds\Concerns\FetchesKinds;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;

abstract class Kind extends Enum
{
    use FetchesKinds;

    protected static function kind(): string
    {
        return class_basename(static::class);
    }

    protected static function definitions(): Collection
    {
        return collect(json_decode(File::get(resource_path('files/lookup/kinds.json')), true))
            ->where('name', static::kind())
            ->mapWithKeys(fn ($kind) => static::fetchKinds($kind));
    }
}
