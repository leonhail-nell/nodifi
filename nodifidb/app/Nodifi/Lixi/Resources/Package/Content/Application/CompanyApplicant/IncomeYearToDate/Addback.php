<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\IncomeYearToDate;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Addback extends FlexibleDataTransferObject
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
    public $interest;

    /** @var float|int|null */
    public $lease;

    /** @var float|int|null */
    public $nonCashBenefits;

    /** @var float|int|null */
    public $nonRecurringExpenses;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\IncomeYearToDate\Addback\OtherAddback[]|null */
    public ?array $otherAddback;

    /** @var float|int|null */
    public $paymentToDirector;

    /** @var float|int|null */
    public $salary;

    /** @var float|int|null */
    public $superannuationExcess;
}
