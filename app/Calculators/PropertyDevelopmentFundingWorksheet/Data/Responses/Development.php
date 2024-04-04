<?php

declare(strict_types=1);

namespace App\Calculators\PropertyDevelopmentFundingWorksheet\Data\Responses;

use App\Data\Data;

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
        public ?IndividualCost $developmentSubtotal,
    ) {
    }
}
