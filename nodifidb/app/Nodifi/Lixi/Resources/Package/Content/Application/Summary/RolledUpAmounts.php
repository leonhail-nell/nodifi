<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Summary;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class RolledUpAmounts extends FlexibleDataTransferObject
{
    /** @var float|int|null */
    public $totalCreditLimitAmount;

    /** @var float|int|null */
    public $totalSecurityAmount;
}
