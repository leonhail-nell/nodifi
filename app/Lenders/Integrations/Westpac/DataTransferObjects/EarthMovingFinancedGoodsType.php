<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class EarthMovingFinancedGoodsType extends DataTransferObject
{
    public string $UniqueID;

    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\EarthMovingFinancedGoodType[]|null */
    public ?array $earthMovingFinancedGood;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
