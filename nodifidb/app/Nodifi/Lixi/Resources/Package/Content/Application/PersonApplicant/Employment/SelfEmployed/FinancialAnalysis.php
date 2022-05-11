<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class FinancialAnalysis extends FlexibleDataTransferObject
{
    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed\FinancialAnalysis\CompanyFinancials[] */
    public array $companyFinancials;
}
