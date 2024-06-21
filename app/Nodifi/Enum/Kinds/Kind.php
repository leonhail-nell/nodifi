<?php

namespace App\Nodifi\Enum\Kinds;

use App\Enums\Concerns\TriesFromNull;
use App\Nodifi\Enum\Enum;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;

abstract class Kind extends Enum
{
    use TriesFromNull;

    protected static function source(): string
    {
        return class_basename(static::class);
    }

    protected static function definitions(): Collection
    {
        return collect(json_decode(File::get(resource_path('files/lookup/kinds.json')), true))
            ->where('name', static::source())
            ->mapWithKeys(fn ($kind) => static::fetchKinds($kind));
    }

    private static function fetchKinds(array $kind): array
    {
        $result = [];

        $result[$kind['id']] = $kind['name'];

        if (array_key_exists('children', $kind)) {
            foreach ($kind['children'] as $children) {
                $result = array_merge($result, static::fetchKinds($children));
            }
        }

        return $result;
    }
}
