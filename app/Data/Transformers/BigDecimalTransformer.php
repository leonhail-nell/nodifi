<?php

declare(strict_types=1);

namespace App\Data\Transformers;

use Brick\Math\BigDecimal;
use Spatie\LaravelData\Support\DataProperty;
use Spatie\LaravelData\Transformers\Transformer;

class BigDecimalTransformer implements Transformer
{
    public function transform(DataProperty $property, mixed $value): mixed
    {
        return BigDecimal::of($value)->toFloat();
    }
}
