<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Insurance;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class CommissionPayable extends FlexibleDataTransferObject
{
    /** @var float|int|null */
    public $amount;

    /** @var float|int|null */
    public $percentage;

    public ?string $x_Payer;
}
