<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Collection;

/**
 * This trait is consists of all the Financial Objects (e.g. incomes, assets, liabilities, expenses) total field calculations.
 *
 * ! ATTENTION:
 * All functions are re-usable. Please be aware when updating.
 * Please global search for any other uses this trait.
 */
trait FinancialObjectsTotalCalculation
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
}
