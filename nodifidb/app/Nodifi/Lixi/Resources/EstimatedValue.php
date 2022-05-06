<?php

namespace App\Nodifi\Lixi\Resources;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class EstimatedValue extends FlexibleDataTransferObject
{
    public ?float $value;
}
