<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Liability;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Repayment extends FlexibleDataTransferObject
{
    public int $sequenceNumber;

    public ?string $principalPayment;

    public float $repaymentAmount;

    public string $repaymentFrequency;
}
