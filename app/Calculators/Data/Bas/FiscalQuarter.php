<?php

declare(strict_types=1);

namespace App\Calculators\Data\Bas;

use App\Data\Data;
use App\Nodifi\Money\Money;
use DateTimeInterface;

class FiscalQuarter extends Data
{
    public function __construct(
        public DateTimeInterface $endDate,
        public Money $totalSalesExGst,
        public Money $gstOnSales,
        public Money $totalPurchasesExGst,
        public Money $gstOnPurchases,
        public Money $adjustments,
        public Money $salariesAndWages,
    ) {
    }
}
