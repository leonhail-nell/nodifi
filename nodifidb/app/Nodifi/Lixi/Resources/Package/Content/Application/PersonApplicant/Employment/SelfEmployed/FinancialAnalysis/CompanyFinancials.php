<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed\FinancialAnalysis;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class CompanyFinancials extends FlexibleDataTransferObject
{
    public int $sequenceNumber;

    public string $x_CompanyFinancials;
}
