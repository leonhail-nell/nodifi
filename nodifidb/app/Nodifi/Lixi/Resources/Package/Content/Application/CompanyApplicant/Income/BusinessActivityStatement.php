<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\Income;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class BusinessActivityStatement extends FlexibleDataTransferObject
{
    public int $sequenceNumber;

    public int $quarter;

    public float $salesAmount;
}
