<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed\FinancialAnalysis;

use App\Nodifi\Lixi\Concerns\Sequenced;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class CompanyFinancials extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?string $x_CompanyFinancials;
}
