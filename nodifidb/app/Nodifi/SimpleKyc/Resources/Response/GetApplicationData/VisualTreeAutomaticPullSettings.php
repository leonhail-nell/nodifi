<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData;

use Spatie\DataTransferObject\DataTransferObject;

class VisualTreeAutomaticPullSettings extends DataTransferObject
{
    public string $stopAtLessThanTwentyFivePercentDefinedAsBeneficialOwnership;

    public string $stopIfHitMaximumOfRegistryPulls;

    public string $stopIfNonBeneficiallyOwned;

    public string $stopIfCompanyIsAShareholderOfANonBeneficiallyOwnedCompany;
}
