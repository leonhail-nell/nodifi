<?php

declare(strict_types=1);

namespace App\Models\Salesforce;

use App\Nodifi\Concerns\Makeable;
use Illuminate\Support\Facades\Date;

abstract class Model
{
    use Makeable;

    protected static string $table;

    protected function __construct(protected array $attributes)
    {
    }

    public static function find(string $id): ?static
    {
        $table = static::$table;
        $objectKey = "{$table}/{$id}";
        $cacheKey = 'sf.levin.'.$objectKey;

        $data = cache()->remember(
            $cacheKey,
            Date::now()->addDay(),
            fn () => app('forrest.levin')->sobjects($objectKey)
        );

        if (! $data) {
            return null;
        }

        return new static((array) $data);
    }

    public function __get(string $name)
    {
        return $this->attributes[$name] ?? null;
    }

    public function getAttributes(): array
    {
        return $this->attributes;
    }
}
