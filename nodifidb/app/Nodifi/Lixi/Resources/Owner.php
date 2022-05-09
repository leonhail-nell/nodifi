<?php

namespace App\Nodifi\Lixi\Resources;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Owner extends FlexibleDataTransferObject
{
    public int $sequenceNumber;

    public string $x_Party;

    public float $percent;
}
