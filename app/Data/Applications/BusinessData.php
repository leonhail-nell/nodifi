<?php

declare(strict_types=1);

namespace App\Data\Applications;

use App\Data\KindData;
use App\Data\MoneyData;
use App\Models\Application\Business;
use App\Nodifi\Support\SumOfExpenses;
use DateTimeImmutable;
use Spatie\LaravelData\Data;

class BusinessData extends Data
{
    public function __construct(
        public int $id,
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
            MoneyData::from($business->incomes->sum('net_monthly_amount')),
            MoneyData::from($business->assets->sum('asset_value')),
            MoneyData::from($business->liabilities->sum('amount_financed')),
            MoneyData::from($business->liabilities->sum('amount_owing')),
            MoneyData::from(SumOfExpenses::make($business->expenses)->monthlyHouseholdExpenses()),
            MoneyData::from($business->incomes->sum('revenue')),
            MoneyData::from($business->incomes->sum('depreciation')),
            MoneyData::from($business->incomes->sum('profit_before_tax_annual'))
        );
    }
}
