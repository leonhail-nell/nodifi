<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Lenders\Integrations\Westpac\Enum;

final class FinancialAssetFinancedGoodType extends FinancedGoodType
{
    public ?Enum\FinancialAssetFinancedGood\SubFinancedGoodType $subFinancedGoodType;
}
