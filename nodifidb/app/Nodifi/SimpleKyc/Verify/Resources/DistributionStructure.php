<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Resources;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class DistributionStructure extends FlexibleDataTransferObject
{
    public string $distributionCalculationMethod;

    public string $numberOfSharesUnitsIssued;

    public string $extensiveShareholding;
}
