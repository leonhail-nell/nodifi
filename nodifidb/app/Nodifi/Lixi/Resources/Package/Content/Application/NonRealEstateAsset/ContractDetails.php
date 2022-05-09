<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ContractDetails extends FlexibleDataTransferObject
{
    public ?string $x_Vendor;

    public ?float $GSTAmount;

    public ?float $inputTaxCredit;

    public ?float $otherCost;

    public float $totalCost;
}
