<?php

declare(strict_types=1);

namespace App\Calculators\StatementsOfPosition\Data;

use App\Data\Data;
use App\Nodifi\Money\Money;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class LiabilityTotal extends Data
{
    public function __construct(
        public LiabilityCategory $category,
        public Money $amount,
    ) {
    }
}
