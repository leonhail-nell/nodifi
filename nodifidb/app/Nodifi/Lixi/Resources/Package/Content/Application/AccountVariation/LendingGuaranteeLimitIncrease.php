<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\AccountVariation;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class LendingGuaranteeLimitIncrease extends FlexibleDataTransferObject
{
    /** @var float|int|null */
    public $increaseAmount;

    /** @var float|int|null */
    public $newLimit;
}
