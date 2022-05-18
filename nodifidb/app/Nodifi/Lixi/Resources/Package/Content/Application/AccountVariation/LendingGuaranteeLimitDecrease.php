<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\AccountVariation;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class LendingGuaranteeLimitDecrease extends FlexibleDataTransferObject
{
    /** @var float|int|null */
    public $decreaseAmount;

    /** @var float|int|null */
    public $newLimit;
}
