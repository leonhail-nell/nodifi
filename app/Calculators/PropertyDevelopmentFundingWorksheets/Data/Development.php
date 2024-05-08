<?php

declare(strict_types=1);

namespace App\Calculators\PropertyDevelopmentFundingWorksheets\Data;

use App\Data\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class Development extends Data
{
    public function __construct(
        public IndividualCost $constructionCosts,
        public IndividualCost $contingency,
        public IndividualCost $councilFees,
        public IndividualCost $statutoryCosts,
        public IndividualCost $consultants,
        public IndividualCost $strataCosts,
        public IndividualCost $managementFees,
        public IndividualCost $marketing,
        public IndividualCost $sellingCosts,
        public IndividualCost $financingCosts,
        public IndividualCost $openSpaceFees,
    ) {
    }
}
