<?php

declare(strict_types=1);

namespace App\Data\Applications;

use App\Data\KindData;
use App\Data\MoneyData;
use App\Models\Application\Business;
use App\Nodifi\Support\SumOfExpenses;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use DateTimeImmutable;
use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class BusinessData extends Data implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;

    public function __construct(
        public string $id,
        public ?KindData $kind,
        public string $abnNumber,
        public string $acnNumber,
        public string $registeredBusinessName,
        public string $address,
        public string $natureOfBusiness,
        public ?DateTimeImmutable $dateRegisteredAbn,
        public ?DateTimeImmutable $dateRegisteredGst,
        public MoneyData $totalMonthlyIncome,
        public MoneyData $totalAssetValue,
        public MoneyData $totalBorrowed,
        public MoneyData $totalOwing,
        public MoneyData $totalMonthlyExpenses,
        public MoneyData $totalRevenue,
        public MoneyData $totalDepreciation,
        public MoneyData $totalProfitBeforeTax,
    ) {
    }

    public static function fromBusiness(Business $business): self
    {
        $incomes = $business->incomes()->get();
        $assets = $business->assets()->get();
        $liabilities = $business->liabilities()->get();
        $expenses = $business->expenses()->get();

        return new static(
            $business->id,
            KindData::tryFrom($business->kind),
            $business->abn_number ?: '',
            $business->acn_number ?: '',
            $business->registered_business_name ?: '',
            $business->addresses->first()?->fullAddress() ?: '',
            $business->nature_of_business ?: '',
            $business->date_registered_abn ?: null,
            $business->date_registered_gst ?: null,
            MoneyData::from($incomes->sum('net_monthly_amount')),
            MoneyData::from($assets->sum('asset_value')),
            MoneyData::from($liabilities->sum('amount_financed')),
            MoneyData::from($liabilities->sum('amount_owing')),
            MoneyData::from(SumOfExpenses::make($expenses)->monthlyHouseholdExpenses()),
            MoneyData::from($incomes->sum('revenue')),
            MoneyData::from($incomes->sum('depreciation')),
            MoneyData::from($incomes->sum('profit_before_tax_annual'))
        );
    }
}
