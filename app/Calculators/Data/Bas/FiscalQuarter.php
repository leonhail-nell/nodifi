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
        public Money $totalSales,
        public bool $totalSalesIncludesGst,
        public Money $totalPurchases,
        public bool $totalPurchasesIncludesGst,
        public Money $adjustments,
        public Money $salariesAndWages,
    ) {
    }
}
