<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class BeneficialOwnershipUltimateControl extends FlexibleDataTransferObject
{
    public string $beneficialOwnershipThreshold;

    public string $ownershipCalculationMethod;

    public string $calculateBasedOffIssuedSharesOrAllocatedShares;
}
