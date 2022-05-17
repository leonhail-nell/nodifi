<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\Business\FinancialAnalysis;

use App\Nodifi\Lixi\Concerns\Sequenced;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class CompanyFinancials extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?string $x_CompanyFinancials;
}
