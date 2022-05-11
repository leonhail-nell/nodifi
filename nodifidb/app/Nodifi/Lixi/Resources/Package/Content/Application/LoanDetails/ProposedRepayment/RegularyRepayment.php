<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\ProposedRepayment;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class RegularyRepayment extends FlexibleDataTransferObject
{
    public int $sequenceNumber;

    public ?string $uniqueID;

    public float $amount;

    public string $frequency;
}
