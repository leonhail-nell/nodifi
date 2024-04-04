<?php

declare(strict_types=1);

namespace App\Calculators\PropertyDevelopmentFundingWorksheet\Data\Responses;

use App\Data\Data;

class Acquisition extends Data
{
    public function __construct(
        public IndividualCost $landValuation,
        public IndividualCost $acquisitionCosts,
        public IndividualCost $approvalCosts,
        public IndividualCost $otherCosts,
        public ?IndividualCost $acquisitionSubtotal,
    ) {
    }
}
