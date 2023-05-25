<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class MedicalFinancedGoodsType extends DataTransferObject
{
    public string $UniqueID;

    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\MedicalFinancedGoodType[]|null */
    public ?array $medicalFinancedGood;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
