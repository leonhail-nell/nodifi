<?php

declare(strict_types=1);

namespace App\Calculators\Data\Bas;

use App\Calculators\Requests\BasCalculatorRequest;
use App\Data\Data;
use App\Nodifi\Money\Money;
use Illuminate\Support\Facades\Date;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;

class BasCalculatorInput extends Data
{
    public function __construct(
        #[DataCollectionOf(FiscalQuarter::class)]
        public DataCollection $fiscalQuarters,
    ) {
    }

    public static function fromRequest(BasCalculatorRequest $request): self
    {
        return static::from([
            'fiscalQuarters' => collect($request->fiscalQuarters)
                ->map(fn ($quarter) => new FiscalQuarter(
                    endDate: Date::parse($quarter['endDate']),
                    totalSalesExGst: Money::make($quarter['totalSalesExGst']),
                    gstOnSales: Money::make($quarter['gstOnSales']),
                    totalPurchasesExGst: Money::make($quarter['totalPurchasesExGst']),
                    gstOnPurchases: Money::make($quarter['gstOnPurchases']),
                    adjustments: Money::make($quarter['adjustments']),
                    salariesAndWages: Money::make($quarter['salariesAndWages'])
                )),
        ]);
    }
}
