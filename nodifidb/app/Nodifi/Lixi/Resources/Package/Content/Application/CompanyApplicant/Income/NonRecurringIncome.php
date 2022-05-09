<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\Income;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class NonRecurringIncome extends FlexibleDataTransferObject
{
    public int $sequenceNumber;

    public string $description;

    public float $amount;

    public string $type;
}
