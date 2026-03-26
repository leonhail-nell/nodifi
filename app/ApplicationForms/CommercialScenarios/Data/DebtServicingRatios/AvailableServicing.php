<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Data\DebtServicingRatios;

use App\Calculators\FinancialScorecards\Data\Period;
use App\Calculators\FinancialScorecards\Data\Scorecard;
use App\Data\Data;
use App\Nodifi\Money\Money;

class AvailableServicing extends Data
{
    public function __construct(
        public string $id,
        public string $name,
        public Money $netProfitBeforeTax,
        public Money $amortisation,
        public Money $depreciation,
        public Money $interest,
        public Money $totalIncomeExpenseAdjustments,
        public Money $ownersSalaryAdjustments,
    ) {}

    public static function fromScorecardAndYear(Scorecard $scorecard, string $year): self
    {
        /** @var \App\Calculators\FinancialScorecards\Data\Period $period */
        $period = $scorecard->periods->first(fn (Period $period) => $period->year === $year);

        return new static(
            id: $scorecard->businessId,
            name: $scorecard->businessName,
            netProfitBeforeTax: $period->netProfitBeforeTax,
            amortisation: $period->amortisationAmount,
            depreciation: $period->depreciationAmount,
            interest: $period->interestPaid,
            totalIncomeExpenseAdjustments: $period->totalIncomeExpenseAdjustments,
            ownersSalaryAdjustments: $period->ownersSalaryAdjustments,
        );
    }
}
