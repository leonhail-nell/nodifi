<?php

declare(strict_types=1);

namespace App\Models\Salesforce;

use App\Nodifi\Concerns\Makeable;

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
        $data = app('forrest.levin')->sobjects("{$table}/{$id}");

        if (! $data) {
            return null;
        }

        return new static($data);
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
