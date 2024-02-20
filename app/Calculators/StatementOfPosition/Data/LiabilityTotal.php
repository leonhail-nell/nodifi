<?php

declare(strict_types=1);

namespace App\Calculators\StatementOfPosition\Data;

use App\Data\Data;
use App\Nodifi\Money\Money;

class LiabilityTotal extends Data
{
    public function __construct(
        public LiabilityCategory $category,
        public Money $amount,
    ) {
    }
}
