<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\AccountVariation;

use App\Nodifi\Lixi\LixiDataTransferObject;

class LendingGuaranteeLimitDecrease extends LixiDataTransferObject
{
    /** @var float|int|null */
    public $decreaseAmount;

    /** @var float|int|null */
    public $newLimit;
}
