<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Liability;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class PercentOwned extends FlexibleDataTransferObject
{
    public ?string $proportions;

    /** @var \App\Nodifi\Lixi\Resources\Owner[]|nul */
    public ?array $owner;
}
