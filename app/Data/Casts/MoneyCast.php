<?php

declare(strict_types=1);

namespace App\Data\Casts;

use App\Nodifi\Money\Money;
use Spatie\LaravelData\Casts\Cast;
use Spatie\LaravelData\Support\Creation\CreationContext;
use Spatie\LaravelData\Support\DataProperty;

class MoneyCast implements Cast
{
    public function cast(DataProperty $property, mixed $value, array $properties, CreationContext $context): mixed
    {
        if (is_array($value) && array_key_exists('value', $value)) {
            return Money::make($value['value']);
        }

        return Money::make($value);
    }
}
