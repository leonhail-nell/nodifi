<?php

declare(strict_types=1);

namespace App\Calculators\PropertyDevelopmentFundingWorksheet\Data\Responses;

use App\Data\Data;

class DevelopmentCosts extends Data
{
    public function __construct(
        public Acquisition $acquisition,
        public Development $development,
        public IndividualCost $gst,
        public IndividualCost $capitalisedInterest,
        public ?IndividualCost $totalDevelopmentCosts,
    ) {
    }
}
