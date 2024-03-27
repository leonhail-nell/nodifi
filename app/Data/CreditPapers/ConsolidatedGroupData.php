<?php

declare(strict_types=1);

namespace App\Data\CreditPapers;

use App\Data\Data;

class ConsolidatedGroupData extends Data
{
    public function __construct(
        public bool $hasScorecard,
        public bool $hasAnnualisedDataComments,
        public bool $hasFinancialAnalysis,
    ) {
    }

    public static function fromDefaults(): self
    {
        return new static(
            hasScorecard: false,
            hasAnnualisedDataComments: false,
            hasFinancialAnalysis: false
        );
    }
}
