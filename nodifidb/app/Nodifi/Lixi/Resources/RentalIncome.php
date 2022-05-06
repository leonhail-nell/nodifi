<?php

namespace App\Nodifi\Lixi\Resources;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class RentalIncome extends FlexibleDataTransferObject
{
    public int $sequenceNumber;

    public float $netRentalAmount;

    public string $netRentalAmountFrequency;
}
