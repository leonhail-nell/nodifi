<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData;

use Spatie\DataTransferObject\DataTransferObject;

class BeneficialOwnershipUltimateControl extends DataTransferObject
{
    public string $beneficialOwnershipThreshold;

    public string $ownershipCalculationMethod;

    public string $calculateBasedOffIssuedSharesOrAllocatedShares;
}
