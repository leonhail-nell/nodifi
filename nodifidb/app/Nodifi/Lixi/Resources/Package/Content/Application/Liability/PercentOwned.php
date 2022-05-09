<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Liability;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class PercentOwned extends FlexibleDataTransferObject
{
    /** @var \App\Nodifi\Lixi\Resources\Owner[]|nul */
    public ?array $owner;
}
