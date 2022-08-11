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
     * Total current/secondary income of each App\Models\Application\Person
     * 
     * @param $incomes - Collection of App\Models\Application\Income
     * @return array
     */
    public static function getTotalIncome(Collection $incomes)
    {
        return $incomes->where('income_situation', '<>', 'Previous')
                    ->mapToGroups(function ($item, $key){
                       $personName = $item->people()->first()->first_name.' '.$item->people()->first()->last_name;
                       return [    
                           $personName.' Income' => $item->net_monthly_amount
                       ];
                    })
                    ->map(function ($item, $key){
                       return $item->sum();
                   })->toArray();
    }
    
    /**
     * Total monthly expenses
     * 
     * @param $expenses - Collection of App\Models\Application\Expense
     * @return decimal
     */
    public static function getTotalExpenses(Collection $expenses)
    {
        return $expenses->map(function ($item, $key) {
            return self::getMonthlyValue($item->payment_amount, $item->payment_frequency);
        })->sum();
    }
    
    /**
     * Total assets
     * 
     * @param $assets - Collection of App\Models\Application\Asset
     * @return decimal
     */
    public static function getTotalAssets(Collection $assets)
    {
        return $assets->map(function ($item, $key){
            return $item->asset_value;
        })->sum();
    }
    
    /**
     * Total liabilities
     * 
     * @param $liabilities - Collection of App\Models\Application\Liability
     * @return decimal
     */
    public static function getTotalLiabilities(Collection $liabilities)
    {
        return $liabilities->where('to_be_paid_out','No')
                           ->map(function ($item, $key){
                                return $item->amount_owing;
                            })->sum();
    }

    private static function getMonthlyValue($paymentAmount, $frequency)
    {
        $frequencyValue = [
            'Annual' => 1,
            'Fortnightly' => 26,
            'Weekly' => 52,
        ];

        return ($frequency === "Monthly") ? $paymentAmount : ($paymentAmount * $frequencyValue[$frequency]) / 12;
    }
}
