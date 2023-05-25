<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class OfficeEquipmentFinancedGoodsType extends DataTransferObject
{
    public string $UniqueID;

    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\OfficeEquipmentFinancedGoodType[]|null */
    public ?array $officeEquipmentFinancedGood;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
