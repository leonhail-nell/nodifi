<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class CarsType extends DataTransferObject
{
    public string $UniqueID;

    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\CarType[]|null */
    public ?array $car;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
