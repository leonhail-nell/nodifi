<?php

declare(strict_types=1);

namespace App\Calculators\StatementsOfPosition\Data;

use App\Data\Data;
use App\Nodifi\Money\Money;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class Liability extends Data
{
    public function __construct(
        public LiabilityCategory $category,
        public string $description,
        public Money $amount,
    ) {
    }
}
