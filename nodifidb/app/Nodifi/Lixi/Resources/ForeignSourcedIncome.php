<?php

namespace App\Nodifi\Lixi\Resources;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ForeignSourcedIncome extends FlexibleDataTransferObject
{
    public float $AUDAmount;

    public string $primaryForeignCurrency;
}
