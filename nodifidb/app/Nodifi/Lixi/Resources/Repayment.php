<?php

namespace App\Nodifi\Lixi\Resources;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Repayment extends FlexibleDataTransferObject
{
    public int $sequenceNumber;

    public ?string $uniqueID;

    public ?string $x_Repayment;
}
