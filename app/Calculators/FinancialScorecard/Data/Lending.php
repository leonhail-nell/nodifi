<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecard\Data;

use App\Data\Data;
use App\Nodifi\Money\Money;
use Spatie\LaravelData\Attributes\WithoutValidation;

class Lending extends Data
{
    #[WithoutValidation]
    public Money $totalExistingLending;

    public function __construct(
        public Money $currentLoans,
        public Money $nonCurrentLoans,
    ) {
        $this->totalExistingLending = $currentLoans->add($nonCurrentLoans);
    }
}
