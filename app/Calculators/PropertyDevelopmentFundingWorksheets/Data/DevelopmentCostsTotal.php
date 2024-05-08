<?php

declare(strict_types=1);

namespace App\Calculators\PropertyDevelopmentFundingWorksheets\Data;

use App\Data\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class DevelopmentCostsTotal extends Data
{
    public function __construct(
        public IndividualCostTotal $landValuation,
        public IndividualCostTotal $acquisitionCosts,
        public IndividualCostTotal $approvalCosts,
        public IndividualCostTotal $otherCosts,
        public IndividualSubtotal $acquisitionSubtotal,
        public IndividualCostTotal $constructionCosts,
        public IndividualCostTotal $contingency,
        public IndividualCostTotal $councilFees,
        public IndividualCostTotal $statutoryCosts,
        public IndividualCostTotal $consultants,
        public IndividualCostTotal $strataCosts,
        public IndividualCostTotal $managementFees,
        public IndividualCostTotal $marketing,
        public IndividualCostTotal $sellingCosts,
        public IndividualCostTotal $financingCosts,
        public IndividualCostTotal $openSpaceFees,
        public IndividualSubtotal $developmentSubtotal,
        public IndividualCostTotal $gst,
        public IndividualCostTotal $capitalisedInterest,
        public IndividualSubtotal $totalDevelopmentCostsSubtotal,
    ) {
    }
}
