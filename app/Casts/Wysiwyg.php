<?php

declare(strict_types=1);

namespace App\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use InvalidArgumentException;
use Mews\Purifier\Facades\Purifier;
use Stringable;

class Wysiwyg implements CastsAttributes
{
    public function get(Model $model, string $key, mixed $value, array $attributes): ?string
    {
        return match (true) {
            is_string($value) || $value instanceof Stringable => Str::squish(Purifier::clean((string) $value)),
            is_null($value) => $value,
            default => throw new InvalidArgumentException('Cannot cast value.'),
        };
    }

    public function set(Model $model, string $key, mixed $value, array $attributes): mixed
    {
        return is_string($value) || $value instanceof Stringable
            ? Str::squish(Purifier::clean((string) $value))
            : $value;
    }
}
