<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Resources;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class SettingsApplied extends FlexibleDataTransferObject
{
    public string $countryRiskLevel;

    public string $beneficialOwnershipControl;

    public BeneficialOwnershipUltimateControl $beneficialOwnershipUltimateControl;

    public string $jointOwnershipSettings;

    public VisualTreeAutomaticPullSettings $visualTreeAutomaticPullSettings;
}
