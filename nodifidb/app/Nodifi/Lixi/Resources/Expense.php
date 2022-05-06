<?php

namespace App\Nodifi\Lixi\Resources;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

abstract class Expense extends FlexibleDataTransferObject
{
    public float $amount;

    public string $category;

    public string $frequency;

    public int $sequenceNumber;
}
