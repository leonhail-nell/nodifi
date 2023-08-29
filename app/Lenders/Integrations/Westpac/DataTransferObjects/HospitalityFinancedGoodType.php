<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Lenders\Integrations\Westpac\Enum;

final class HospitalityFinancedGoodType extends FinancedGoodType
{
    public ?string $assetCondition;

    public ?Enum\HospitalityFinancedGood\SubFinancedGoodType $subFinancedGoodType;
}
