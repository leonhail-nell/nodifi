<?php

declare(strict_types=1);

namespace App\Calculators\PropertyDevelopmentFundingWorksheet\Data;

use App\Data\Data;
use App\Data\Transformers\IterableTransformer;
use App\Nodifi\Money\Money;
use Illuminate\Support\Collection;
use Spatie\LaravelData\Attributes\WithTransformer;

class PropertyTotal extends Data
{
    public function __construct(
        #[WithTransformer(IterableTransformer::class)]
        public Collection $grossValues,
        public int $totalProperties,
        public Money $grossRealisableValue,
    ) {
    }

    /**
     * @param  \Illuminate\Support\Collection<array-key, \App\Calculators\PropertyDevelopmentFundingWorksheet\Data\PropertyData>  $properties
     */
    public static function fromPropertyDataCollection(Collection $properties): self
    {
        return new static(
            grossValues: $grossValues = $properties->map(fn (PropertyData $property) => $property->unitValue->multipliedBy($property->units)),
            totalProperties: $properties->map->units->sum(),
            grossRealisableValue: Money::make(0)->add(...$grossValues),
        );
    }
}
