<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Resources;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class VisualTreeAutomaticPullSettings extends FlexibleDataTransferObject
{
    public string $stopAtLessThanTwentyFivePercentDefinedAsBeneficialOwnership;

    public int $stopIfHitMaximumOfRegistryPulls;

    public string $stopIfNonBeneficiallyOwned;

    public string $stopIfCompanyIsAShareholderOfANonBeneficiallyOwnedCompany;
}
