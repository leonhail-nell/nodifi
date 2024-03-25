<?php

declare(strict_types=1);

namespace App\Data\CreditPapers;

use App\Data\Data;

class BusinessData extends Data
{
    public function __construct(
        public string $businessId,
        public bool $hasDetails,
        public bool $hasFinancialScorecard,
        public bool $hasAnnualisedData,
        public bool $hasFinancialAnalysis,
    ) {
    }
}
