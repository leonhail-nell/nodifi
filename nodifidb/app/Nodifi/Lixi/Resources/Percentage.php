<?php

namespace App\Nodifi\Lixi\Resources;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Percentage extends FlexibleDataTransferObject
{
    public ?float $rate;
}
