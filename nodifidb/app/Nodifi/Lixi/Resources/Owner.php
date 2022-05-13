<?php

namespace App\Nodifi\Lixi\Resources;

use App\Nodifi\Lixi\Concerns\Sequenced;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Owner extends FlexibleDataTransferObject
{
    use Sequenced;

    public string $x_Party;

    public ?float $percent;
}
