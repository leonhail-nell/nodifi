<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\SalesChannel;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Commission extends FlexibleDataTransferObject
{
    public int $sequenceNumber;

    public float $trail;
}
