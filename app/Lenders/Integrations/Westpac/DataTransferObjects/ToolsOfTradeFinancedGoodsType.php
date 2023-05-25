<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class ToolsOfTradeFinancedGoodsType extends DataTransferObject
{
    public string $UniqueID;

    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\ToolsOfTradeFinancedGoodType[]|null */
    public ?array $toolsOfTradeFinancedGood;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
