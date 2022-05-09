<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Resources\Package\Content\Application\Liability\AccountNumber;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Liability\PercentOwned;
use App\Nodifi\Lixi\Resources\Package\Term;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Liability extends FlexibleDataTransferObject
{
    public int $sequenceNumber;

    public ?float $annualInterestRate;

    public ?string $closingOnSettlement;

    public ?float $originalAmount;

    public ?string $originalLoanPurpose;

    public ?string $clearingFromThisLoan;

    public float $outstandingBalance;

    public string $type;

    public ?AccountNumber $accountNumber;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Liability\Repayment[] */
    public array $repayment;

    public ?PercentOwned $percentOwned;

    public ?Term $remainingTerm;
}
