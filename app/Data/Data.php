<?php

declare(strict_types=1);

namespace App\Data;

use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use Illuminate\Validation\Validator;
use Spatie\LaravelData\Data as LaravelData;
use Spatie\LaravelData\Optional;

abstract class Data extends LaravelData implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;

    public static function tryFrom(mixed $value): ?self
    {
        return is_null($value) ? null : static::from($value);
    }

    public static function structure(array $input = null): array
    {
        return collect($input ?? static::empty())
            ->map(fn ($value, $key) => is_array($value) ? static::structure($value) : $key)
            ->toArray();
    }

    public static function defaultOptional(array $input = null): self
    {
        return static::from(
            collect(static::structure())
                ->mapWithKeys(fn ($property) => [$property => Optional::create()])
                ->merge($input)
                ->toArray()
        );
    }

    public static function withValidator(Validator $validator): void
    {
        $validator->setRules([]);
    }
}
