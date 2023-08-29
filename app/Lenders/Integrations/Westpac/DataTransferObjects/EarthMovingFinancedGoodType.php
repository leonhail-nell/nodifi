<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Lenders\Integrations\Westpac\Enum;

final class EarthMovingFinancedGoodType extends FinancedGoodType
{
    public ?Enum\EarthMovingFinancedGood\SubFinancedGoodType $subFinancedGoodType;
}
