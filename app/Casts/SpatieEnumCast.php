<?php

declare(strict_types=1);

namespace App\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;
use Spatie\Enum\Enum;

/**
 * @implements CastsAttributes<Enum, Enum|string|int>
 */
final readonly class SpatieEnumCast implements CastsAttributes
{
    /**
     * @param  class-string<Enum>  $enumClass
     */
    public function __construct(
        private string $enumClass,
    ) {}

    /**
     * @param  array<string, mixed>  $attributes
     */
    public function get(Model $model, string $key, mixed $value, array $attributes): ?Enum
    {
        if (is_null($value)) {
            return null;
        }

        return ($this->enumClass)::from($value);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    public function set(Model $model, string $key, mixed $value, array $attributes): int|string|null
    {
        if (is_null($value)) {
            return null;
        }

        if ($value instanceof Enum) {
            return $value->value;
        }

        return ($this->enumClass)::from($value)->value;
    }
}
