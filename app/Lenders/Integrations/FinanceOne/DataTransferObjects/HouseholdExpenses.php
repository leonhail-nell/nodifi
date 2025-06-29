<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\DataTransferObjects;

use App\Models\Application\Application;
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

    public static function fromApplication(Application $application): self
    {
        /** @var \App\Models\Application\Expense|null $livingExpense */
        $livingExpense = $application->expenses->first->isLivingExpenses();

        return new self([
            'livingExpenses' => is_null($livingExpense) ? Money::make(0) : $livingExpense->sumLivingExpenseTypes(),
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
}
