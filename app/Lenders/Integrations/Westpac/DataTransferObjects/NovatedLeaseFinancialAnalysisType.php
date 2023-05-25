<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Nodifi\Money\Money;

final class NovatedLeaseFinancialAnalysisType extends DataTransferObject
{
    public string $UniqueID;

    public ?Money $salary;

    public ?string $salaryFrequency;

    public ?Money $overtime;

    public ?string $overtimeFrequency;

    public ?Money $commission;

    public ?string $commissionFrequency;

    public ?Money $rentalIncome;

    public ?Money $dividends;

    public ?string $dividendsFrequency;

    public ?Money $governmentPayments;

    public ?string $governmentPaymentsFrequency;

    public ?Money $totalIncome;

    public ?Money $novatedLease;

    public ?Money $mortgage;

    public ?Money $rentalExpenses;

    public ?string $rentalExpensesFrequency;

    public ?Money $creditCards;

    public ?Money $loans;

    public ?Money $otherBorrowings;

    public ?Money $otherExpenses;

    public ?string $otherExpensesFrequency;

    public ?Money $livingCosts;

    public ?Money $monthlySurplus;

    public ?Money $discountedMonthlySurplus;

    public ?float $cashCoverRatio;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
