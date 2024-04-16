<?php

declare(strict_types=1);

namespace App\Calculators\PropertyDevelopmentFundingWorksheet\Data;

use App\Data\Data;
use App\Nodifi\Money\Money;

class PropertyData extends Data
{
    public function __construct(
        public int $index,
        public string $typeOfProperty,
        public string $units,
        public Money $unitValue,
    ) {
    }
}
