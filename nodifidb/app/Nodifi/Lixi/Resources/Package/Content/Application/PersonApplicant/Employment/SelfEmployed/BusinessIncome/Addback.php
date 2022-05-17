<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed\BusinessIncome;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Addback extends FlexibleDataTransferObject
{
    public ?float $allowances;

    public ?float $amortisationOfGoodwill;

    public ?float $bonus;

    public ?float $carExpense;

    public ?float $carryForwardLosses;

    public ?float $depreciation;

    public ?float $distributionFromPartnership;

    public ?float $distributionFromTrust;

    public ?float $dividends;

    public ?float $interest;

    public ?float $lease;

    public ?float $nonCashBenefits;

    public ?float $nonRecurringExpenses;

    public ?float $salary;

    public ?float $superannuationExcess;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed\BusinessIncome\Addback\OtherAddback[]|null */
    public ?array $otherAddback;
}
