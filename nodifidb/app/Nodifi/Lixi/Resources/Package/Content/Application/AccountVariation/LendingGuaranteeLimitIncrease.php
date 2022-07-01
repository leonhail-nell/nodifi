<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\AccountVariation;

use App\Nodifi\Lixi\LixiDataTransferObject;

class LendingGuaranteeLimitIncrease extends LixiDataTransferObject
{
    /** @var float|int|null */
    public $increaseAmount;

    /** @var float|int|null */
    public $newLimit;
}
