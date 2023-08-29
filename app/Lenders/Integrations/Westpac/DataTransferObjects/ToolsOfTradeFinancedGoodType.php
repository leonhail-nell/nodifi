<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Lenders\Integrations\Westpac\Enum;

final class ToolsOfTradeFinancedGoodType extends FinancedGoodType
{
    public ?string $assetCondition;

    public ?Enum\ToolsOfTradeFinancedGood\SubFinancedGoodType $subFinancedGoodType;
}
