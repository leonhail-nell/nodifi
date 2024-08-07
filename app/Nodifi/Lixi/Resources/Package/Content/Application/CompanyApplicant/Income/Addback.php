<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\Income;

use App\Nodifi\Lixi\LixiDataTransferObject;

class Addback extends LixiDataTransferObject
{
    /** @var float|int|null */
    public $allowances;

    /** @var float|int|null */
    public $amortisationOfGoodwill;

    /** @var float|int|null */
    public $bonus;

    /** @var float|int|null */
    public $carExpense;

    /** @var float|int|null */
    public $carryForwardLosses;

    /** @var float|int|null */
    public $depreciation;

    /** @var float|int|null */
    public $instantAssetWriteOff;

    /** @var float|int|null */
    public $interest;

    /** @var float|int|null */
    public $lease;

    /** @var float|int|null */
    public $nonCashBenefits;

    /** @var float|int|null */
    public $nonRecurringExpenses;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\Income\Addback\OtherAddback[]|null */
    public ?array $otherAddback;

    /** @var float|int|null */
    public $paymentToDirector;

    /** @var float|int|null */
    public $salary;

    /** @var float|int|null */
    public $superannuationExcess;

    /** @var float|int|null */
    public $totalAddbacks;
}
