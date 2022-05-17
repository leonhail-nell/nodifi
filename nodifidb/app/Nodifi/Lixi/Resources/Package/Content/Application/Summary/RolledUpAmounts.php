<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Summary;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class RolledUpAmounts extends FlexibleDataTransferObject
{
    public ?float $totalCreditLimitAmount;

    public ?float $totalSecurityAmount;
}
