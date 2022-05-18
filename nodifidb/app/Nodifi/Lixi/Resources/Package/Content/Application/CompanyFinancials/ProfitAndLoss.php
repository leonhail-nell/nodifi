<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyFinancials;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ProfitAndLoss extends FlexibleDataTransferObject
{
    /** @var float|int|null */
    public $EBIT;

    /** @var float|int|null */
    public $EBITDA;

    /** @var float|int|null */
    public $amortisationExpense;

    /** @var float|int|null */
    public $costOfGoodsSold;

    /** @var float|int|null */
    public $depreciationExpense;

    /** @var float|int|null */
    public $grossProfit;

    /** @var float|int|null */
    public $incomeTax;

    /** @var float|int|null */
    public $interestExpense;

    /** @var float|int|null */
    public $leaseExpenses;

    /** @var float|int|null */
    public $netProfitBeforeTax;

    /** @var float|int|null */
    public $nonCashBenefits;

    /** @var float|int|null */
    public $nonRecurringExpenses;

    /** @var float|int|null */
    public $nonRecurringIncome;

    /** @var float|int|null */
    public $operatingExpenses;

    /** @var float|int|null */
    public $paymentsToDirectors;

    /** @var float|int|null */
    public $sales;

    /** @var float|int|null */
    public $totalExpenses;
}
