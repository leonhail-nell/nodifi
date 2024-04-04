<?php

declare(strict_types=1);

namespace App\Calculators\PropertyDevelopmentFundingWorksheet\Data\Responses;

use App\Data\Data;
use App\Nodifi\Money\Money;

class IndividualCost extends Data
{
    public function __construct(
        public Money $totalCost,
        public Money $contribution,
        public ?Money $bankFunding,
        public ?Money $perUnit,
    ) {
    }
}
