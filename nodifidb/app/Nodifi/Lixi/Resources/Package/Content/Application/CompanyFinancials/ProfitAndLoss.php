<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyFinancials;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ProfitAndLoss extends FlexibleDataTransferObject
{
    public ?float $EBIT;

    public ?float $EBITDA;

    public ?float $amortisationExpense;

    public ?float $costOfGoodsSold;

    public ?float $depreciationExpense;

    public ?float $grossProfit;

    public ?float $incomeTax;

    public ?float $interestExpense;

    public ?float $leaseExpenses;

    public ?float $netProfitBeforeTax;

    public ?float $nonCashBenefits;

    public ?float $nonRecurringExpenses;

    public ?float $nonRecurringIncome;

    public ?float $operatingExpenses;

    public ?float $paymentsToDirectors;

    public ?float $sales;

    public ?float $totalExpenses;
}
