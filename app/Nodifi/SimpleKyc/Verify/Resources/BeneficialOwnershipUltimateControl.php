<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Resources;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class BeneficialOwnershipUltimateControl extends FlexibleDataTransferObject
{
    public string $beneficialOwnershipThreshold;

    public string $ownershipCalculationMethod;

    public string $calculateBasedOffIssuedSharesOrAllocatedShares;
}
