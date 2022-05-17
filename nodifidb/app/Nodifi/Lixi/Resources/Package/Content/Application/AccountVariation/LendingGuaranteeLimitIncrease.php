<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\AccountVariation;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class LendingGuaranteeLimitIncrease extends FlexibleDataTransferObject
{
    public ?float $increaseAmount;

    public ?float $newLimit;
}
