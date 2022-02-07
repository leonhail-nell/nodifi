<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class VisualTreeAutomaticPullSettings extends FlexibleDataTransferObject
{
    public string $stopAtLessThanTwentyFivePercentDefinedAsBeneficialOwnership;

    public string $stopIfHitMaximumOfRegistryPulls;

    public string $stopIfNonBeneficiallyOwned;

    public string $stopIfCompanyIsAShareholderOfANonBeneficiallyOwnedCompany;
}
