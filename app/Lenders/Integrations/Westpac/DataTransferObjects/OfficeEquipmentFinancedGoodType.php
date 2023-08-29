<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Lenders\Integrations\Westpac\Enum;

final class OfficeEquipmentFinancedGoodType extends FinancedGoodType
{
    public ?string $assetCondition;

    public ?Enum\OfficeEquipmentFinancedGood\SubFinancedGoodType $subFinancedGoodType;
}
