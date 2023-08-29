<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Lenders\Integrations\Westpac\Enum;

final class OtherFinancedGoodType extends FinancedGoodType
{
    public ?Enum\OtherFinancedGood\SubFinancedGoodType $subFinancedGoodType;
}
