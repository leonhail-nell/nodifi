<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData;

use Spatie\DataTransferObject\DataTransferObject;

class SettingsApplied extends DataTransferObject
{
    public string $countryRiskLevel;

    public string $beneficialOwnershipControl;

    public BeneficialOwnershipUltimateControl $beneficialOwnershipUltimateControl;

    public string $jointOwnershipSettings;

    public VisualTreeAutomaticPullSettings $visualTreeAutomaticPullSettings;
}
