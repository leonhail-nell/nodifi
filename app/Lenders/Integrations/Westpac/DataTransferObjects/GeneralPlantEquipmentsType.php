<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class GeneralPlantEquipmentsType extends DataTransferObject
{
    public string $UniqueID;

    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\GeneralPlantEquipmentType[]|null */
    public ?array $generalPlantEquipment;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
