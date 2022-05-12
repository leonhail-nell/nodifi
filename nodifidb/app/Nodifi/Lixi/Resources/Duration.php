<?php

namespace App\Nodifi\Lixi\Resources;

use App\Nodifi\Lixi\Enum\DurationUnit;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Duration extends FlexibleDataTransferObject
{
    public int $length;

    public ?DurationUnit $units;
}
