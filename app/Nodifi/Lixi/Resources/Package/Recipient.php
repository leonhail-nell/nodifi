<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Package\Recipient\Software;

class Recipient extends LixiDataTransferObject
{
    use Sequenced;

    public ?string $description;

    public ?string $LIXICode;

    public ?string $routingCode;

    public ?Software $software;
}
