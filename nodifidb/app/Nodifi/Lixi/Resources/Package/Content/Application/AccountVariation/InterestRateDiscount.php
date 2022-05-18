<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\AccountVariation;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class InterestRateDiscount extends FlexibleDataTransferObject
{
    /** @var float|int|null */
    public $discountRate;
}
