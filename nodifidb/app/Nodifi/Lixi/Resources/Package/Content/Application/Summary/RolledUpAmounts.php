<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Summary;

use App\Nodifi\Lixi\LixiDataTransferObject;

class RolledUpAmounts extends LixiDataTransferObject
{
    /** @var float|int|null */
    public $totalCreditLimitAmount;

    /** @var float|int|null */
    public $totalSecurityAmount;
}
