<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecards\Data\Annualisation;

use App\Data\Data;

class BalanceSheet extends Data
{
    public function __construct(
        public ?BalanceSheetReview $creditorTermsOfTrade = null,
        public ?BalanceSheetReview $debitorTermsOfTrade = null,
        public ?BalanceSheetReview $inventoryTurnover = null,
    ) {
    }
}
