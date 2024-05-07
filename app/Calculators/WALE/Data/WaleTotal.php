<?php

declare(strict_types=1);

namespace App\Calculators\WALE\Data;

use App\Data\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class WaleTotal extends Data
{
    public function __construct(
        public float $totalYearsByIncome,
        public float $totalYearsByArea,
    ) {
    }
}
