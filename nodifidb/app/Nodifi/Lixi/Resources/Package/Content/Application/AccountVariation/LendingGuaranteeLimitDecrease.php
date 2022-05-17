<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\AccountVariation;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class LendingGuaranteeLimitDecrease extends FlexibleDataTransferObject
{
    public ?float $decreaseAmount;

    public ?float $newLimit;
}
