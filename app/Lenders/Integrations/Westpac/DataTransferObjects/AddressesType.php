<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class AddressesType extends DataTransferObject
{
    public string $UniqueID;

    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\AddressType[]|null */
    public ?array $address;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
