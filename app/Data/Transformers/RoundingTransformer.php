<?php

declare(strict_types=1);

namespace App\Data\Transformers;

use Spatie\LaravelData\Support\DataProperty;
use Spatie\LaravelData\Support\Transformation\TransformationContext;
use Spatie\LaravelData\Transformers\Transformer;

class RoundingTransformer implements Transformer
{
    public function __construct(
        protected int $precision = 2,
    ) {}

    public function transform(DataProperty $property, mixed $value, TransformationContext $context): float
    {
        return round($value, $this->precision);
    }
}
