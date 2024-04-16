<?php

declare(strict_types=1);

namespace App\Calculators\PropertyDevelopmentFundingWorksheet\Data;

use App\Data\Data;
use App\Nodifi\Money\Money;

class PropertyGross extends Data
{
    public function __construct(
        public int $index,
        public Money $grossValue,
    ) {
    }

    public static function fromPropertyData(PropertyData $property): self
    {
        return new static(
            grossValue: $property->unitValue->toRational()->multipliedBy($property->units)->toMoney(),
            index: $property->index,
        );
    }
}
