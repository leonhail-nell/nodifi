<?php

declare(strict_types=1);

namespace App\ApplicationForms\AssetsAndLiabilities\Data\Responses;

use App\Data\Data;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\FinancialObjects\FinancialObject;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class IndexGroupedRowData extends Data
{
    public function __construct(
        public Money $assetValue,
        public Money $borrowed,
        public Money $owing,
        public Money $monthlyExpense,
        /** @var \App\ApplicationForms\AssetsAndLiabilities\Data\Responses\IndexRowData[] */
        public array $rows,
    ) {
    }

    public static function fromFinancialObjects(FinancialObject ...$financialObjects): self
    {
        $financialObjects = collect($financialObjects);

        return new self(
            assetValue: Money::make($financialObjects->sum(fn ($fo) => $fo->asset?->asset_value)),
            borrowed: Money::make($financialObjects->sum(fn ($fo) => $fo->liabilities->sum->amount_financed)),
            owing: Money::make($financialObjects->sum(fn ($fo) => $fo->liabilities->sum->amount_owing)),
            monthlyExpense: Money::make(0)->add(...$financialObjects->flatMap(fn ($fo) => $fo->expenses->map->monthly_amount)),
            rows: $financialObjects
                ->map(IndexRowData::fromFinancialObject(...))
                ->all()
        );
    }
}
