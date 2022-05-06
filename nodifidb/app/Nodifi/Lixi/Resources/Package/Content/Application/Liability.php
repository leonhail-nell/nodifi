<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Resources\Package\Content\Application\Liability\AccountNumber;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Liability extends FlexibleDataTransferObject
{
    public int $sequenceNumber;

    public ?string $clearingFromThisLoan;

    public float $outstandingBalance;

    public string $type;

    public ?AccountNumber $accountNumber;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Liability\Repayment[] */
    public array $repayment;
}
