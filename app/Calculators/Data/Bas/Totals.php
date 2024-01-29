<?php

declare(strict_types=1);

namespace App\Calculators\Data\Bas;

use App\Data\Data;
use App\Nodifi\Money\Money;

class Totals extends Data
{
    public function __construct(
        public Money $totalSalesExGst,
        public Money $gstOnSales,
        public Money $salesIncGst,
        public Money $totalPurchasesExGst,
        public Money $gstOnPurchases,
        public Money $purchasesIncGst,
        public Money $adjustments,
        public Money $salariesAndWages,
        public Money $totalExpensesExGst,
        public Money $basProfit,
    ) {
    }
}
