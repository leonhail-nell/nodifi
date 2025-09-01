<?php

declare(strict_types=1);

namespace App\Data\Casts;

use Spatie\LaravelData\Casts\Cast;
use Spatie\LaravelData\Support\DataProperty;

class SpatieEnumCast implements Cast
{
    public function cast(DataProperty $property, mixed $value, array $context): mixed
    {
        /** @var class-string|null $enum */
        $enum = collect($property->type->acceptedTypes)
            ->keys()
            ->shift();

        return is_null($enum) ? null : $enum::tryFrom($value);
    }
}
