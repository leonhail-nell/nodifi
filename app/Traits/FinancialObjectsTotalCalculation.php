<?php

namespace App\Traits;

use App\Models\Application\Loan;
use App\Nodifi\Enum\Values\Frequency;
use Illuminate\Support\Collection;

/**
 * ! ATTENTION:
 * All functions are re-usable. Please be aware when updating.
 * Please global search for any other uses this trait.
 */
trait FinancialObjectsTotalCalculation
{
    public function getTotalMonthlyIncome(Collection $incomes): float
    {
        return $incomes
            ->where('income_situation', '<>', 'Previous')
            ->sum('net_monthly_amount');
    }

    public function getTotalMonthlyExpenses(Collection $expenses): float
    {
        return $expenses->sum(
            fn ($item) => $this->getMonthlyValue($item->payment_amount, $item->payment_frequency)
        );
    }

    public function getTotalAssetValue(Collection $assets): float
    {
        return $assets->sum('asset_value');
    }

    public function getTotalLiabilities(Collection $liabilities): float
    {
        return $liabilities
            ->filter(function ($liability) {
                return $liability->to_be_paid_out == 'No' || is_null($liability->to_be_paid_out);
            })
            ->sum('amount_owing');
    }

    public function getTotalCommission(Loan $loan, array $fieldsToSum): float
    {
        return collect($loan->toArray())
            ->when(! empty($fieldsToSum), fn (Collection $fields) => $fields->only($fieldsToSum))
            ->sum();
    }

    public function getMonthlyValue(?float $amount, ?string $frequency): float
    {
        if (is_null($amount)) {
            return 0;
        }

        if (is_null($frequency = Frequency::tryFrom($frequency))) {
            return 0;
        }

        // Daily values should be omitted
        if ($frequency->isDaily()) {
            return 0;
        }

        return ($amount * $frequency->annualMultiplier()) / 12;
    }
}
