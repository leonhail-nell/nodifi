<?php

declare(strict_types=1);

namespace App\Nodifi\Support;

use App\Models\Application\Expense;
use App\Nodifi\Enum\Kinds\Expense as ExpenseKind;
use App\Nodifi\Enum\Values\Frequency;
use Illuminate\Support\Collection;

final class SumOfExpenses
{
    private function __construct(
        private Collection $expenses,
        readonly bool $excludeToBePaidOut = false,
    ) {
        if ($excludeToBePaidOut) {
            $this->expenses = $this->expenses->reject(function (Expense $expense) {
                return $expense->liabilities->first()?->isToBePaidOut() ?? false;
            });
        }
    }

    /**
     * @param  \Illuminate\Support\Collection<array-key, \App\Models\Application\Expense>  $expenses
     */
    public static function make(Collection $expenses, bool $excludeToBePaidOut = false): self
    {
        return new self($expenses, $excludeToBePaidOut);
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
            ExpenseKind::lineOfCreditSecured(),
        ]);
    }

    public function monthlyAssetExpenses()
    {
        return $this->toMonthly([
            ExpenseKind::otherAssetLoan(),
            ExpenseKind::carLoan(),
            ExpenseKind::equipmentFinance(),
            ExpenseKind::novatedLease(),
        ]);
    }

    public function monthlyUnsecuredExpenses()
    {
        return $this->toMonthly([
            ExpenseKind::unsecuredPersonalLoan(),
            ExpenseKind::otherLoan(),
            ExpenseKind::loanAsGuarantor(),
            ExpenseKind::interestFreeFinance(),
            ExpenseKind::payDayLoan(),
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
            ExpenseKind::creditCard(),
            ExpenseKind::fuelCard(),
            ExpenseKind::lineOfCreditUnsecured(),
            ExpenseKind::overdraft(),
            ExpenseKind::storeCard(),
            ExpenseKind::carLoan(),
            ExpenseKind::equipmentFinance(),
            ExpenseKind::novatedLease(),
            ExpenseKind::otherAssetLoan(),
            ExpenseKind::mortgageOwnerOccupied(),
            ExpenseKind::ownOutright(),
            ExpenseKind::interestFreeFinance(),
            ExpenseKind::loanAsGuarantor(),
            ExpenseKind::otherLoan(),
            ExpenseKind::payDayLoan(),
            ExpenseKind::unsecuredPersonalLoan(),
            ExpenseKind::lineOfCreditSecured(),
            ExpenseKind::mortgageInvestment(),
            ExpenseKind::HECSHelp(),
            ExpenseKind::otherExpense(),
            ExpenseKind::outstandingTaxation(),
        ]);
    }

    public function monthlyTotalExpenses()
    {
        return $this->toMonthly([
            ExpenseKind::creditCard(),
            ExpenseKind::fuelCard(),
            ExpenseKind::lineOfCreditUnsecured(),
            ExpenseKind::overdraft(),
            ExpenseKind::storeCard(),
            ExpenseKind::livingExpenses(),
            ExpenseKind::carLoan(),
            ExpenseKind::equipmentFinance(),
            ExpenseKind::novatedLease(),
            ExpenseKind::otherAssetLoan(),
            ExpenseKind::boarder(),
            ExpenseKind::employerProvided(),
            ExpenseKind::livingWithParents(),
            ExpenseKind::mortgageOwnerOccupied(),
            ExpenseKind::ownOutright(),
            ExpenseKind::renterAgent(),
            ExpenseKind::renterPrivate(),
            ExpenseKind::interestFreeFinance(),
            ExpenseKind::loanAsGuarantor(),
            ExpenseKind::otherLoan(),
            ExpenseKind::payDayLoan(),
            ExpenseKind::unsecuredPersonalLoan(),
            ExpenseKind::lineOfCreditSecured(),
            ExpenseKind::mortgageInvestment(),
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
