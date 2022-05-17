<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Liability;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Arrears extends FlexibleDataTransferObject
{
    public ?float $amount;

    public ?int $numberOfMissedPayments;
}
