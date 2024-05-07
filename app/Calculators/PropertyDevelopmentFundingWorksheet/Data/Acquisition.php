<?php

declare(strict_types=1);

namespace App\Calculators\PropertyDevelopmentFundingWorksheet\Data;

use App\Data\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class Acquisition extends Data
{
    public function __construct(
        public IndividualCost $landValuation,
        public IndividualCost $acquisitionCosts,
        public IndividualCost $approvalCosts,
        public IndividualCost $otherCosts,
    ) {
    }
}
