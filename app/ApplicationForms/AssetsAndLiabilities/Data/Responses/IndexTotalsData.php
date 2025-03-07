<?php

declare(strict_types=1);

namespace App\ApplicationForms\AssetsAndLiabilities\Data\Responses;

use App\Data\Data;
use App\Models\Application\Business;
use App\Models\Application\Liability;
use App\Models\Application\Person;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\FinancialObjects\FinancialObject;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class IndexTotalsData extends Data
{
    public function __construct(
        public Money $assetValue,
        public Money $borrowed,
        public Money $owing,
        public Money $monthlyExpense,
    ) {}

    public static function fromHousehold(
        Person $primaryPerson,
        ?Person $secondaryPerson,
    ): self {
        $assets = $primaryPerson->assets
            ->concat($secondaryPerson?->assets ?: [])
            ->unique('id')
            ->map(FinancialObject::from(...));

        $liabilities = $primaryPerson->liabilities
            ->concat($secondaryPerson?->liabilities ?: [])
            ->filter(fn (Liability $liability) => $liability->assets->isEmpty())
            ->unique('id')
            ->map(FinancialObject::from(...));

        $assetsAndLiabilities = $assets->concat($liabilities);

        return new self(
            assetValue: Money::make($assetsAndLiabilities->sum(fn (FinancialObject $fo) => $fo->asset?->asset_value ?: 0)),
            borrowed: Money::make($assetsAndLiabilities->sum(fn (FinancialObject $fo) => $fo->liabilities->sum(fn (Liability $l) => $l->amount_borrowed->toFloat()))),
            owing: Money::make($assetsAndLiabilities->sum(fn (FinancialObject $fo) => $fo->liabilities->sum->amount_owing ?: 0)),
            monthlyExpense: Money::make(0)->add(...$assetsAndLiabilities->flatMap(fn (FinancialObject $fo) => $fo->expenses->pluck('monthly_amount'))),
        );
    }

    public static function fromPerson(Person $person): self
    {
        $assets = $person
            ->assets
            ->map(FinancialObject::from(...));

        $liabilities = $person
            ->liabilities
            ->filter(fn (Liability $liability) => $liability->assets->isEmpty())
            ->map(FinancialObject::from(...));

        $assetsAndLiabilities = $assets->concat($liabilities);

        return new self(
            assetValue: Money::make($assetsAndLiabilities->sum(fn (FinancialObject $fo) => $fo->asset?->asset_value ?: 0)),
            borrowed: Money::make($assetsAndLiabilities->sum(fn (FinancialObject $fo) => $fo->liabilities->sum(fn (Liability $l) => $l->amount_borrowed->toFloat()))),
            owing: Money::make($assetsAndLiabilities->sum(fn (FinancialObject $fo) => $fo->liabilities->sum->amount_owing ?: 0)),
            monthlyExpense: Money::make(0)->add(...$assetsAndLiabilities->flatMap(fn (FinancialObject $fo) => $fo->expenses->pluck('monthly_amount'))),
        );
    }

    public static function fromBusiness(Business $business): self
    {
        $assets = $business
            ->assets
            ->map(FinancialObject::from(...));

        $liabilities = $business
            ->liabilities
            ->filter(fn (Liability $liability) => $liability->assets->isEmpty())
            ->map(FinancialObject::from(...));

        $assetsAndLiabilities = $assets->concat($liabilities);

        return new self(
            assetValue: Money::make($assetsAndLiabilities->sum(fn (FinancialObject $fo) => $fo->asset?->asset_value ?: 0)),
            borrowed: Money::make($assetsAndLiabilities->sum(fn (FinancialObject $fo) => $fo->liabilities->sum(fn (Liability $l) => $l->amount_borrowed->toFloat()))),
            owing: Money::make($assetsAndLiabilities->sum(fn (FinancialObject $fo) => $fo->liabilities->sum->amount_owing ?: 0)),
            monthlyExpense: Money::make(0)->add(...$assetsAndLiabilities->flatMap(fn (FinancialObject $fo) => $fo->expenses->pluck('monthly_amount'))),
        );
    }
}
