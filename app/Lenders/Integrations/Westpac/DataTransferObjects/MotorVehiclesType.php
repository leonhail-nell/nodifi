<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class MotorVehiclesType extends DataTransferObject
{
    public string $UniqueID;

    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\MotorVehicleType[]|null */
    public ?array $motorVehicle;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
