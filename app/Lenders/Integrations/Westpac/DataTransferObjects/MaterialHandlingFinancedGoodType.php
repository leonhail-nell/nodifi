<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Lenders\Integrations\Westpac\Enum;

final class MaterialHandlingFinancedGoodType extends FinancedGoodType
{
    public ?Enum\MaterialHandlingFinancedGood\SubFinancedGoodType $subFinancedGoodType;
}
