<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class RateComposition extends FlexibleDataTransferObject
{
    public int $sequenceNumber;

    public float $originatorMargin;

    public float $totalInterestRate;
}
