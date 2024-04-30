<?php

declare(strict_types=1);

namespace App\Calculators\WALE\Data;

use App\Data\Data;
use App\Nodifi\Money\Money;

class Lease extends Data
{
    public function __construct(
        public ?Money $annualRent,
        public ?string $address = '',
        public ?string $lettableArea = '',
        public ?string $remainingTerm = '',
    ) {
    }
}
