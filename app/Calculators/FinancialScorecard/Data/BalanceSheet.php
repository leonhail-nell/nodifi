<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecard\Data;

use App\Data\Data;
use App\Nodifi\Money\Money;
use Spatie\LaravelData\Attributes\WithoutValidation;

class BalanceSheet extends Data
{
    #[WithoutValidation]
    public Money $netPosition;

    public function __construct(
        public string $numberOfMonths,
        public Money $cash,
        public Money $accountsReceivable,
        public Money $inventory,
        public Money $fixedAssets,
        public Money $totalAssets,
        public Money $totalCurrentAssets,
        public Money $accountsPayable,
        public Money $totalLiabilities,
        public Money $totalCurrentLiabilities,
    ) {
        $this->netPosition = $this->netPosition();
    }

    private function netPosition(): Money
    {
        return $this->totalAssets->minus($this->totalLiabilities);
    }
}
