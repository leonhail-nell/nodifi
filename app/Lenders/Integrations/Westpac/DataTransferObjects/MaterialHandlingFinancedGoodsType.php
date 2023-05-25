<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class MaterialHandlingFinancedGoodsType extends DataTransferObject
{
    public string $UniqueID;

    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\MaterialHandlingFinancedGoodType[]|null */
    public ?array $materialHandlingFinancedGood;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
