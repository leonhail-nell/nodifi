<?php

declare(strict_types=1);

namespace App\Calculators\PropertyDevelopmentFundingWorksheets\Data;

use App\Data\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class DevelopmentCosts extends Data
{
    public function __construct(
        public Acquisition $acquisition,
        public Development $development,
        public IndividualCost $gst,
        public IndividualCost $capitalisedInterest,
    ) {
    }
}
