<?php

namespace App\Nodifi\Lixi\Resources;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class PercentOwned extends FlexibleDataTransferObject
{
    public ?string $proportions;

    /** @var \App\Nodifi\Lixi\Resources\Owner[]|null */
    public ?array $owner;
}
