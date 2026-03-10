<?php

declare(strict_types=1);

namespace App\Data\Casts;

use Spatie\LaravelData\Casts\Cast;
use Spatie\LaravelData\Support\Creation\CreationContext;
use Spatie\LaravelData\Support\DataProperty;

class SpatieEnumCast implements Cast
{
    public function cast(DataProperty $property, mixed $value, array $properties, CreationContext $context): mixed
    {
        /** @var class-string|null $enum */
        $enum = collect($property->type->getAcceptedTypes())
            ->keys()
            ->first();

        return is_null($enum) ? null : $enum::tryFrom($value);
    }
}
