<?php

namespace App\Nodifi\Lixi\Resources;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Transaction extends FlexibleDataTransferObject
{
    public int $sequenceNumber;

    public string $uniqueID;

    public float $amount;

    public ?float $amountOnMonthlyBasis;

    public string $category;

    public ?string $date;

    public ?string $description;

    public string $type;
}
