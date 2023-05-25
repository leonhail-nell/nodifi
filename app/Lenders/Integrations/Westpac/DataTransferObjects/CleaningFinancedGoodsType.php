<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class CleaningFinancedGoodsType extends DataTransferObject
{
    public string $UniqueID;

    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\CleaningFinancedGoodType[]|null */
    public ?array $cleaningFinancedGood;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
