<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Insurance;

use App\Nodifi\Lixi\Enum\FrequencyShortList;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Premium extends FlexibleDataTransferObject
{
    public ?float $amount;

    public ?FrequencyShortList $frequency;
}
