<?php

namespace App\Nodifi\Lixi\Resources\Package;

use App\Nodifi\Lixi\Concerns\Sequenced;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Recipient extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?string $LIXICode;
}
