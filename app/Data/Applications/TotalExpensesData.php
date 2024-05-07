<?php

declare(strict_types=1);

namespace App\Data\Applications;

use App\Data\MoneyData;
use App\Nodifi\Support\SumOfExpenses;
use Illuminate\Support\Collection;
use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class TotalExpensesData extends Data
{
    public function __construct(
        public MoneyData $foodAndClothing,
        public MoneyData $transport,
        public MoneyData $utilitiesAndRates,
        public MoneyData $lifestyle,
        public MoneyData $tvAndComminications,
        public MoneyData $childCareFees,
        public MoneyData $familyExpenses,
        public MoneyData $insurance,
        public MoneyData $education,
        public MoneyData $otherLivingExpenses,
        public MoneyData $rentAndBoard,
        public MoneyData $propertyLoans,
        public MoneyData $assetLoans,
        public MoneyData $unsecuredLoans,
        public MoneyData $cardsAndCredit,
        public MoneyData $otherLoans,
        public MoneyData $totalLivingExpenses,
        public MoneyData $totalHouseholdExpenses,
        public MoneyData $totalFinancialExpenses,
        public MoneyData $totalMonthlyExpense,
    ) {
    }

    /**
     * @param \Illuminate\Support\Collection<array-key>, \App\Models\Application\Expenses> $expenses
     */
    public static function fromExpenses(Collection $expenses): self
    {
        return new static(
            MoneyData::from($expenses->sum('living_food_and_clothing')),
            MoneyData::from($expenses->sum('living_transport')),
            MoneyData::from($expenses->sum('living_utilities_and_rates')),
            MoneyData::from($expenses->sum('living_lifestyle')),
            MoneyData::from($expenses->sum('living_tv_and_communications')),
            MoneyData::from($expenses->sum('living_child_care_fees')),
            MoneyData::from($expenses->sum('living_family_maintenance')),
            MoneyData::from($expenses->sum('living_insurance')),
            MoneyData::from($expenses->sum('living_education')),
            MoneyData::from($expenses->sum('living_other_living_expenses')),
            MoneyData::from(SumOfExpenses::make($expenses)->monthlyAccommodationExpenses()),
            MoneyData::from(SumOfExpenses::make($expenses)->monthlyPropertyExpenses()),
            MoneyData::from(SumOfExpenses::make($expenses)->monthlyAssetExpenses()),
            MoneyData::from(SumOfExpenses::make($expenses)->monthlyUnsecuredExpenses()),
            MoneyData::from(SumOfExpenses::make($expenses)->monthlyCardsExpenses()),
            MoneyData::from(SumOfExpenses::make($expenses)->monthlyOtherExpenses()),
            MoneyData::from(SumOfExpenses::make($expenses)->monthlyLivingExpenses()),
            MoneyData::from(SumOfExpenses::make($expenses)->monthlyHouseholdExpenses()),
            MoneyData::from(SumOfExpenses::make($expenses)->monthlyFinancialExpenses()),
            MoneyData::from(SumOfExpenses::make($expenses)->monthlyTotalExpenses()),
        );
    }
}
