<?php

declare(strict_types=1);

namespace App\Calculators\StatementOfPosition\Data;

use App\Data\Data;
use App\Nodifi\Money\Money;

class AssetTotal extends Data
{
    public function __construct(
        public AssetCategory $category,
        public Money $amount,
    ) {
    }
}
