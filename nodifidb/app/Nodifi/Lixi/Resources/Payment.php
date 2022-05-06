<?php

namespace App\Nodifi\Lixi\Resources;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Payment extends FlexibleDataTransferObject
{
    public int $sequenceNumber;

    public string $uniqueID;

    public string $date;

    public float $amount;

    public float $GSTAmount;

    public ?float $GSTRebateAmount;

    public ?string $GSTRebateAmountReplacingPayment;

    public ?string $GSTOnTermChargesIncluded;

    public float $stampDutyAmount;
}
