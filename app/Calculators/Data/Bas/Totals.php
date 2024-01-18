<?php

declare(strict_types=1);

namespace App\Calculators\Data\Bas;

use App\Data\Data;
use App\Nodifi\Money\Money;

class Totals extends Data
{
    public function __construct(
        public Money $totalSales,
        public Money $gstOnSales,
        public Money $salesNetOfGst,
        public Money $totalPurchases,
        public Money $gstOnPurchases,
        public Money $purchasesNetOfGst,
        public Money $adjustments,
        public Money $salariesAndWages,
        public Money $totalExpensesNetOfGst,
        public Money $basProfit,
    ) {
    }
}
