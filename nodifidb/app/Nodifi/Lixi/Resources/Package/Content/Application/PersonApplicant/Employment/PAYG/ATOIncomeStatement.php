<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\PAYG;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ATOIncomeStatement extends FlexibleDataTransferObject
{
    public int $sequenceNumber;

    public string $startDate;

    public string $endDate;

    public float $grossIncome;
}
