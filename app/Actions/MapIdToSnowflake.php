<?php

declare(strict_types=1);

namespace App\Actions;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class MapIdToSnowflake
{
    public function __invoke(string $resource, int $id): int
    {
        if ($id >= 135000000000000000) {
            // This is already a snowflake.
            return $id;
        }

        $filename = match ($resource) {
            'user' => 'snowflakes/users.csv',
            'group' => 'snowflakes/groups.csv',
            'application' => 'snowflakes/applications.csv',
            default => throw new RuntimeException("Invalid resource {$resource} provided to MapIdToSnowflake.")
        };

        if (empty($mappings = Storage::get($filename))) {
            return $id;
        }

        $row = Str::of($mappings)
            ->explode("\n")
            ->first(fn ($row) => filled($row)
                && count($cols = str_getcsv($row)) === 2
                && (int) ($cols[0]) === $id
            );

        return (int) (Str::of($row)
            ->afterLast(',')
            ->toString()) ?: $id;
    }
}
