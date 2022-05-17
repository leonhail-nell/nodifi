<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\AccountVariation;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ChangeRepaymentAmount extends FlexibleDataTransferObject
{
    public ?float $repaymentAmount;
}
