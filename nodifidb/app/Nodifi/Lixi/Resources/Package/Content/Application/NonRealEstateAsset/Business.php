<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset;

use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\Business\FinancialAnalysis;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Business extends FlexibleDataTransferObject
{
    public ?FinancialAnalysis $financialAnalysis;

    public ?string $businessName;

    public ?string $mainBusinessActivity;
}
