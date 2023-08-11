<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\DataTransferObjects;

use App\Models\Application\Application;
use App\Models\Application\Expense as NodifiExpense;
use App\Nodifi\Money\Money;
use Illuminate\Support\Collection;
use Spatie\DataTransferObject\DataTransferObject;

final class HouseholdExpenses extends DataTransferObject
{
    public Money $livingExpenses;

    public int $minorDependants;

    public int $adultDependants;

    public bool $expensesIncludeDependants;

    public bool $sharesLivingExpenses;

    public ?int $livingExpensePercentage;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'livingExpenses' => Money::make($parameters['livingExpenses']),
        ]));
    }

    public static function fromApplication(Application $application): self
    {
        $livingExpense = $application->expenses->first->isLivingExpenses();

        return new self([
            'livingExpenses' => self::sumLivingExpenses($livingExpense),
            'minorDependants' => $application->getPrimaryPerson()->number_of_dependants,
            'adultDependants' => 0,
            'expensesIncludeDependants' => true,
            'sharesLivingExpenses' => $livingExpense?->isShared() ?: false,
            'livingExpensePercentage' => ($livingExpense?->isShared()) ? 50 : 0,
        ]);
    }

    public function toArray(): array
    {
        return collect(array_merge(parent::toArray(), [
            'livingExpenses' => (string) $this->livingExpenses->toDecimal(),
        ]))
            ->unless($this->sharesLivingExpenses, fn (Collection $fields) => $fields->except('livingExpensePercentage'))
            ->toArray();
    }

    private static function sumLivingExpenses(?NodifiExpense $expense): float
    {
        if (is_null($expense)) {
            return 0;
        }

        return collect($expense->only([
            'living_food_and_clothing',
            'living_transport',
            'living_utilities_and_rates',
            'living_lifestyle',
            'living_tv_and_communications',
            'living_child_care_fees',
            'living_family_maintenance',
            'living_insurance',
            'living_education',
            'living_other_living_expenses',
        ]))->sum();
    }
}
