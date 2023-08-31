<?php

declare(strict_types=1);

namespace App\Nodifi\Support;

use App\Models\Application\Expense;
use App\Nodifi\Concerns\Makeable;
use App\Nodifi\Enum\Kinds\Expense as ExpenseKind;
use App\Nodifi\Enum\Values\Frequency;
use Illuminate\Support\Collection;

/**
 * @method static self make(\Illuminate\Support\Collection<array-key, \App\Models\Application\Expense $expenses)
 */
class SumOfExpenses
{
    use Makeable;

    /**
     * @param \Illuminate\Support\Collection<array-key, \App\Models\Application\Expense>
     */
    public function __construct(
        private Collection $expenses,
    ) {
    }

    public function monthlyAccommodationExpenses()
    {
        return $this->toMonthly([
            ExpenseKind::boarder(),
            ExpenseKind::employerProvided(),
            ExpenseKind::livingWithParents(),
            ExpenseKind::renterAgent(),
            ExpenseKind::renterPrivate(),
        ]);
    }

    public function monthlyHouseholdExpenses()
    {
        return $this->toMonthly([
            ExpenseKind::boarder(),
            ExpenseKind::employerProvided(),
            ExpenseKind::livingWithParents(),
            ExpenseKind::renterAgent(),
            ExpenseKind::renterPrivate(),
            ExpenseKind::livingExpenses(),
        ]);

    }

    public function monthlyLivingExpenses()
    {
        return $this->toMonthly([
            ExpenseKind::livingExpenses(),
        ]);
    }

    public function monthlyPropertyExpenses()
    {
        return $this->toMonthly([
            ExpenseKind::mortgageOwnerOccupied(),
            ExpenseKind::mortgageInvestment(),
        ]);
    }

    public function monthlyAssetExpenses()
    {
        return $this->toMonthly([
            ExpenseKind::otherAssetLoan(),
        ]);
    }

    public function monthlyUnsecuredExpenses()
    {
        return $this->toMonthly([
            ExpenseKind::unsecuredPersonalLoan(),
        ]);
    }

    public function monthlyCardsExpenses()
    {
        return $this->toMonthly([
            ExpenseKind::creditCard(),
            ExpenseKind::fuelCard(),
            ExpenseKind::lineOfCreditUnsecured(),
            ExpenseKind::overdraft(),
            ExpenseKind::storeCard(),
        ]);
    }

    public function monthlyOtherExpenses()
    {
        return $this->toMonthly([
            ExpenseKind::HECSHelp(),
            ExpenseKind::otherExpense(),
            ExpenseKind::outstandingTaxation(),
        ]);
    }

    public function monthlyFinancialExpenses()
    {
        return $this->toMonthly([
            ExpenseKind::mortgageOwnerOccupied(),
            ExpenseKind::mortgageInvestment(),
            ExpenseKind::otherAssetLoan(),
            ExpenseKind::unsecuredPersonalLoan(),
            ExpenseKind::creditCard(),
            ExpenseKind::fuelCard(),
            ExpenseKind::lineOfCreditUnsecured(),
            ExpenseKind::overdraft(),
            ExpenseKind::storeCard(),
            ExpenseKind::HECSHelp(),
            ExpenseKind::otherExpense(),
            ExpenseKind::outstandingTaxation(),
        ]);
    }

    public function monthlyTotalExpenses()
    {
        return $this->toMonthly([
            ExpenseKind::boarder(),
            ExpenseKind::employerProvided(),
            ExpenseKind::livingWithParents(),
            ExpenseKind::renterAgent(),
            ExpenseKind::renterPrivate(),
            ExpenseKind::livingExpenses(),
            ExpenseKind::mortgageOwnerOccupied(),
            ExpenseKind::mortgageInvestment(),
            ExpenseKind::otherAssetLoan(),
            ExpenseKind::unsecuredPersonalLoan(),
            ExpenseKind::creditCard(),
            ExpenseKind::fuelCard(),
            ExpenseKind::lineOfCreditUnsecured(),
            ExpenseKind::overdraft(),
            ExpenseKind::storeCard(),
            ExpenseKind::HECSHelp(),
            ExpenseKind::otherExpense(),
            ExpenseKind::outstandingTaxation(),
        ]);
    }

    private function toMonthly(array $expenseKinds): float
    {

        return $this->expenses->filter(fn (Expense $expense) => in_array($expense->kind_id, $expenseKinds)
        )->bcsum(fn (Expense $expense) => NormalisePaymentFrequency::make(
            Frequency::tryFrom($expense->payment_frequency),
            $expense->payment_amount ?: 0,
        )->toMonthly());
    }

}
