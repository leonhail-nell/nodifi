<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Lenders\Integrations\Westpac\Enum;

final class MedicalFinancedGoodType extends FinancedGoodType
{
    public ?string $assetCondition;

    public ?string $servicingHistory;

    public ?Enum\MedicalFinancedGood\SubFinancedGoodType $subFinancedGoodType;
}
