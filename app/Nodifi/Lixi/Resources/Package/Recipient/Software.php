<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Recipient;

use App\Nodifi\Lixi\LixiDataTransferObject;

class Software extends LixiDataTransferObject
{
    public ?string $environment;
}
