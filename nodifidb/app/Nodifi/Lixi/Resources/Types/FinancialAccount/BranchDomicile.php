<?php

namespace App\Nodifi\Lixi\Resources\Types\FinancialAccount;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class BranchDomicile extends FlexibleDataTransferObject
{
    public ?string $internalName;

    public ?string $internalNumber;
}
