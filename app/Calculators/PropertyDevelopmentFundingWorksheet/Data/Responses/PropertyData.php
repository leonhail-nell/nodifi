<?php

declare(strict_types=1);

namespace App\Calculators\PropertyDevelopmentFundingWorksheet\Data\Responses;

use App\Data\Data;
use App\Nodifi\Money\Money;

class PropertyData extends Data
{
    public function __construct(
        public string $typeOfProperty,
        public int $units,
        public Money $unitValue,
        public ?Money $grossValue,
    ) {
    }
}
