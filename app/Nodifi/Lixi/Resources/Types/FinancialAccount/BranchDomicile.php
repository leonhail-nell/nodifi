<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Types\FinancialAccount;

use App\Nodifi\Lixi\LixiDataTransferObject;

class BranchDomicile extends LixiDataTransferObject
{
    public ?string $internalName;

    public ?string $internalNumber;
}
