<?php

namespace App\Nodifi\Lixi\Resources\Package;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Resources\Package\Recipient\Software;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Recipient extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?string $description;

    public ?string $LIXICode;

    public ?string $routingCode;

    public ?Software $software;
}
