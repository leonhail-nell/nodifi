<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyFinancials;

use App\Nodifi\Lixi\LixiDataTransferObject;

class CashFlowStatement extends LixiDataTransferObject
{
    /** @var float|int|null */
    public $adjustedNetProfit;

    /** @var float|int|null */
    public $amortisationExpense;

    /** @var float|int|null */
    public $apparentFundingSurplus;

    /** @var float|int|null */
    public $capexAndInvestment;

    /** @var float|int|null */
    public $cashAfterDividend;

    /** @var float|int|null */
    public $cashFromTrading;

    /** @var float|int|null */
    public $changeInCreditors;

    /** @var float|int|null */
    public $changeInDebtors;

    /** @var float|int|null */
    public $changeInInventory;

    /** @var float|int|null */
    public $changeInOtherAssets;

    /** @var float|int|null */
    public $changeInOtherLiabilities;

    /** @var float|int|null */
    public $depreciationExpense;

    /** @var float|int|null */
    public $dividendPaid;

    /** @var float|int|null */
    public $financing;

    /** @var float|int|null */
    public $financingAdjustment;

    /** @var float|int|null */
    public $fundingRepaid;

    /** @var float|int|null */
    public $investmentsAdjustment;

    /** @var float|int|null */
    public $netCashflow;

    /** @var float|int|null */
    public $netOtherNonCashIncomeOrExpenses;

    /** @var float|int|null */
    public $newFunding;

    /** @var float|int|null */
    public $otherNonCashExpenses;

    /** @var float|int|null */
    public $otherNonCashIncome;
}
