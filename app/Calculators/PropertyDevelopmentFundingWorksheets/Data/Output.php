<?php

declare(strict_types=1);

namespace App\Calculators\PropertyDevelopmentFundingWorksheets\Data;

use App\Data\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class Output extends Data
{
    public function __construct(
        public PropertyTotal $propertyTotal,
        public DevelopmentCostsTotal $developmentCostsTotal,
        public ProfitCalculations $profitCalculations,
    ) {
    }
}
