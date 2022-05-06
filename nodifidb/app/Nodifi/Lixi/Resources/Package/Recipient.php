<?php

namespace App\Nodifi\Lixi\Resources\Package;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Recipient extends FlexibleDataTransferObject
{
    public int $sequenceNumber;

    public string $LIXICode;
}
