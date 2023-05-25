<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class ITandAVFinancedGoodsType extends DataTransferObject
{
    public string $UniqueID;

    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\ITandAVFinancedGoodType[]|null */
    public ?array $ITandAVFinancedGood;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
