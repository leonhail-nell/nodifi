<?php

declare(strict_types=1);

namespace App\Data\CreditPapers;

use App\Data\Data;

class ConsolidatedGroupData extends Data
{
    public function __construct(
        public $financialScorecard = true,
        public $profitability = true,
        public $cashFlow = true,
        public $fundingAndDebtServicing = true,
        public $businessValue = true,
        public $industryAnalysis = true,
        public $observations = true,
    ) {}

    public function areAnySectionsEnabled(): bool
    {
        return $this->financialScorecard
            || $this->profitability
            || $this->cashFlow
            || $this->fundingAndDebtServicing
            || $this->businessValue
            || $this->industryAnalysis
            || $this->observations;
    }
}
