<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class FinancialAssetFinancedGoodsType extends DataTransferObject
{
    public string $UniqueID;

    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\FinancialAssetFinancedGoodType[]|null */
    public ?array $financialAssetFinancedGood;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
