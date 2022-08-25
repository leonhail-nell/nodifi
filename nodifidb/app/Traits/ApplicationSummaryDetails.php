<?php

namespace App\Traits;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Collection;
use App\Models\Application\Loan;

/**
 * 
 * ! ATTENTION:
 * All functions are re-usable. Please be aware when updating.
 * Please global search for any other uses this trait.
 */
trait ApplicationSummaryDetails
{
    /**
     * Frequency value in years then divide into 12 to get the monthly value.
     * see getMonthlyValue function.
     */
    protected array $frequencies = [
        'Annual' => 1,
        'Fortnightly' => 26,
        'Weekly' => 52,
    ];
    
    /**
     * Attribute list of a resource with kebab-case field keys. 
     */
    public function getResourceSummary(Model $resource, array $fieldsToFetch): array
    {
        return collect($resource)->mapWithKeys(fn ($value, $key) => [Str::kebab(Str::camel($key)) => $value])
                        ->only($fieldsToFetch)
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
        return ($loan->actual_broker_fee + $loan->actual_broker_commission_inc_gst);
    }
    
    
    /**
     * Convert the payment into Monthly.
     */
    private function getMonthlyValue(float $paymentAmount, string $frequency): float
    {
        if ($frequency === 'Monthly') {
            return $paymentAmount;
        }

        if (in_array($frequency, array_keys($this->frequencies))) {
            return ($paymentAmount * $this->frequencies[$frequency]) / 12;
        }

        return 0;
    }

}
