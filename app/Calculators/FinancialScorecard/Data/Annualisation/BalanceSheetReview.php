<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecard\Data\Annualisation;

use App\Data\Data;

class BalanceSheetReview extends Data
{
    public function __construct(
        public ?string $days = '',
        public ?string $comments = '',
    ) {
    }
}
