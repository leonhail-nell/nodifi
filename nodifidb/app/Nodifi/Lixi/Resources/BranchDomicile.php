<?php

namespace App\Nodifi\Lixi\Resources;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class BranchDomicile extends FlexibleDataTransferObject
{
    public ?string $internalName;

    public ?string $internalNumber;
}
