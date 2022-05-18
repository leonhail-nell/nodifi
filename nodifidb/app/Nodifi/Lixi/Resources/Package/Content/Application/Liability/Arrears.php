<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Liability;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Arrears extends FlexibleDataTransferObject
{
    /** @var float|int|null */
    public $amount;

    public ?int $numberOfMissedPayments;
}
