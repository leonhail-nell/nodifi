<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\AccountVariation;

use App\Nodifi\Lixi\LixiDataTransferObject;

class InterestRateDiscount extends LixiDataTransferObject
{
    /** @var float|int|null */
    public $discountRate;
}
