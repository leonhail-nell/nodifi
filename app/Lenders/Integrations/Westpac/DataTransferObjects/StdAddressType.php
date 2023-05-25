<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Lenders\Integrations\Westpac\Enum;

final class StdAddressType extends DataTransferObject
{
    public string $UniqueID;

    public ?string $buildingName;

    public ?string $floorNo;

    public ?string $unitNo;

    public ?string $streetNo;

    public ?string $streetName;

    public ?Enum\StreetType $streetType;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
