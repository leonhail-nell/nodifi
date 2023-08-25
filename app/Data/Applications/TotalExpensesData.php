<?php

declare(strict_types=1);

namespace App\Data\Applications;

use App\Data\MoneyData;
use App\Models\Application\Application;
use App\Nodifi\Support\SumOfExpenses;
use Spatie\LaravelData\Data;

class TotalExpensesData extends Data
{
    public function __construct(
        public MoneyData $rentAndBoard,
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
    ) {
    }

    public static function fromApplication(Application $application): TotalExpensesData
    {
        return new self(
            MoneyData::from(SumOfExpenses::make($application->expenses)->monthlyAccommodationExpenses()),
            MoneyData::from($application->expenses->sum('living_food_and_clothing')),
            MoneyData::from($application->expenses->sum('living_transport')),
            MoneyData::from($application->expenses->sum('living_utilities_and_rates')),
            MoneyData::from($application->expenses->sum('living_lifestyle')),
            MoneyData::from($application->expenses->sum('living_tv_and_communications')),
            MoneyData::from($application->expenses->sum('living_child_care_fees')),
            MoneyData::from($application->expenses->sum('living_family_maintenance')),
            MoneyData::from($application->expenses->sum('living_insurance')),
            MoneyData::from($application->expenses->sum('living_education')),
            MoneyData::from($application->expenses->sum('living_other_living_expenses')),
        );
    }
}
