<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyFinancials;

use App\Nodifi\Lixi\LixiDataTransferObject;

class ProfitAndLoss extends LixiDataTransferObject
{
    /** @var float|int|null */
    public $amortisationExpense;

    /** @var float|int|null */
    public $costOfGoodsSold;

    /** @var float|int|null */
    public $depreciationExpense;

    /** @var float|int|null */
    public $depreciationInstantAssetWriteOff;

    /** @var float|int|null */
    public $EBIT;

    /** @var float|int|null */
    public $EBITDA;

    /** @var float|int|null */
    public $grossProfit;

    /** @var float|int|null */
    public $incomeAvailableForServicing;

    /** @var float|int|null */
    public $incomeTax;

    /** @var float|int|null */
    public $interestExpense;

    /** @var float|int|null */
    public $interestExpenseNonOngoingLiability;

    /** @var float|int|null */
    public $leaseExpenses;

    /** @var float|int|null */
    public $netProfitAfterTax;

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
    public $otherAdjustments;

    /** @var float|int|null */
    public $otherExpenses;

    /** @var float|int|null */
    public $otherIncome;

    /** @var float|int|null */
    public $paymentsToDirectors;

    /** @var float|int|null */
    public $paymentsToRelatedParties;

    /** @var float|int|null */
    public $sales;

    /** @var float|int|null */
    public $totalExpenses;
}
