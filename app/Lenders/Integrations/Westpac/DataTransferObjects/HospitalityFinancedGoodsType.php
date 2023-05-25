<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class HospitalityFinancedGoodsType extends DataTransferObject
{
    public string $UniqueID;

    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\HospitalityFinancedGoodType[]|null */
    public ?array $hospitalityFinancedGood;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
