<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\AccountVariation;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ChangeRepaymentAmount extends FlexibleDataTransferObject
{
    /** @var float|int|null */
    public $repaymentAmount;
}
