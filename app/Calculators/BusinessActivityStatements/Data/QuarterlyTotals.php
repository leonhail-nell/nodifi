<?php

declare(strict_types=1);

namespace App\Calculators\BusinessActivityStatements\Data;

use App\Data\Data;
use App\Nodifi\Money\Money;
use Carbon\CarbonImmutable;
use Spatie\LaravelData\Attributes\WithCast;
use Spatie\LaravelData\Attributes\WithTransformer;
use Spatie\LaravelData\Casts\DateTimeInterfaceCast;
use Spatie\LaravelData\Transformers\DateTimeInterfaceTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class QuarterlyTotals extends Data
{
    public function __construct(
        #[WithCast(DateTimeInterfaceCast::class, format: 'Y-m-d')]
        #[WithTransformer(DateTimeInterfaceTransformer::class, format: 'Y-m-d')]
        public CarbonImmutable $endDate,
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
