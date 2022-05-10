<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class BusinessIncomePrevious extends FlexibleDataTransferObject
{
    public float $profitAfterTax;

    public float $profitBeforeTax;

    public string $startDate;
}
