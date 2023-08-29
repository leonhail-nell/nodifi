<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Lenders\Integrations\Westpac\Enum;

final class GeneralPlantEquipmentType extends FinancedGoodType
{
    public ?string $assetCondition;

    public ?int $engineHoursTotal;

    public ?string $servicingHistory;

    public ?Enum\GeneralPlantEquipment\SubFinancedGoodType $subFinancedGoodType;
}
