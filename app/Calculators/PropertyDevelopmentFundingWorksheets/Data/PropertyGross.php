<?php

declare(strict_types=1);

namespace App\Calculators\PropertyDevelopmentFundingWorksheets\Data;

use App\Data\Data;
use App\Nodifi\Money\Money;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class PropertyGross extends Data
{
    public function __construct(
        public int $index,
        public Money $grossValue,
    ) {}

    public static function fromPropertyData(PropertyData $property): self
    {
        return new static(
            grossValue: $property->unitValue ? $property->unitValue->toRational()->multipliedBy($property->units ?: 0)->toMoney() : Money::make(0),
            index: $property->index,
        );
    }
}
