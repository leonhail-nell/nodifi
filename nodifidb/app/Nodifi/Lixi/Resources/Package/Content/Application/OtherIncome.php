<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class OtherIncome extends FlexibleDataTransferObject
{
    public int $sequenceNumber;

    public ?string $description;

    public ?string $governmentBenefitsType;

    public float $netAmount;

    public string $netAmountFrequency;

    public string $type;
}
