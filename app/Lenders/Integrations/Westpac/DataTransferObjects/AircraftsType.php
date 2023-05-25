<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class AircraftsType extends DataTransferObject
{
    public string $UniqueID;

    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\AircraftType[]|null */
    public ?array $aircraft;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
