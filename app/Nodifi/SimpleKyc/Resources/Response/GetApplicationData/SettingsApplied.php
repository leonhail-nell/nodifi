<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class SettingsApplied extends FlexibleDataTransferObject
{
    public string $countryRiskLevel;

    public string $beneficialOwnershipControl;

    public BeneficialOwnershipUltimateControl $beneficialOwnershipUltimateControl;

    public string $jointOwnershipSettings;

    public VisualTreeAutomaticPullSettings $visualTreeAutomaticPullSettings;
}
