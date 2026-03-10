<?php

declare(strict_types=1);

namespace App\Calculators\PropertyDevelopmentFundingWorksheets\Data;

use App\Data\Data;
use App\Nodifi\Money\Money;
use Illuminate\Support\Collection;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class PropertyTotal extends Data
{
    public function __construct(
        #[DataCollectionOf(PropertyGross::class)]
        public DataCollection $grossValues,
        public int $totalProperties,
        public Money $grossRealisableValue,
    ) {}

    /**
     * @param  \Illuminate\Support\Collection<array-key, \App\Calculators\PropertyDevelopmentFundingWorksheets\Data\PropertyData>  $properties
     */
    public static function fromPropertyDataCollection(Collection $properties): self
    {
        return new static(
            grossValues: $grossValues = PropertyGross::collect($properties, DataCollection::class),
            totalProperties: $properties->map->units->sum(),
            grossRealisableValue: $grossValues->reduce(fn (Money $carry, PropertyGross $property) => $carry->add($property->grossValue), Money::make(0)),
        );
    }
}
