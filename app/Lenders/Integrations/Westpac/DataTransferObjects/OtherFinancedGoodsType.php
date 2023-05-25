<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class OtherFinancedGoodsType extends DataTransferObject
{
    public string $UniqueID;

    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\OtherFinancedGoodType[]|null */
    public ?array $otherFinancedGood;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
