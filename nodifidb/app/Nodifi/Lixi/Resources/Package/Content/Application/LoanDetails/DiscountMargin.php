<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class DiscountMargin extends FlexibleDataTransferObject
{
    public int $sequenceNumber;

    public float $discountRate;
}
