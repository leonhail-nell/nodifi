<?php

namespace App\Traits;

use App\Models\Application\Loan;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use App\Nodifi\Enum\Values\Frequency;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Support\Collection;

/**
 * ! ATTENTION:
 * All functions are re-usable. Please be aware when updating.
 * Please global search for any other uses this trait.
 */
trait ApplicationSummaryDetails
{
    /**
     * Attribute list of a resource with kebab-case field keys.
     */
    public function summarise(Arrayable $resource, array $fieldsToFetch = []): array
    {
        return collect($resource->toArray())
            ->kebabKeys()
            ->map(fn ($value) => is_double($value) ? sprintf('%.2f', $value) : $value)
            ->when(! empty($fieldsToFetch), fn (Collection $fields) => $fields->only($fieldsToFetch))
            ->toArray();
    }

    /**
     * Total current/secondary income.
     */
    public function getTotalIncome(Collection $incomes): float
    {
        return $incomes->where('income_situation', '<>', 'Previous')->sum('net_monthly_amount');
    }

    /**
     * Total monthly expenses.
     */
    public function getTotalExpenses(Collection $expenses): float
    {
        return $expenses->sum(fn ($item) => $this->getMonthlyValue($item->payment_amount, $item->payment_frequency));
    }

    public function getTotalAssets(Collection $assets): float
    {
        return $assets->sum('asset_value');
    }

    public function getTotalLiabilities(Collection $liabilities): float
    {
        return $liabilities->where('to_be_paid_out', 'No')->sum('amount_owing');
    }

    public function getTotalCommission(Loan $loan): float
    {
        return $loan->actual_broker_fee + $loan->actual_broker_commission_inc_gst;
    }

    private function getMonthlyValue(float $amount, string $frequency): float
    {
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
