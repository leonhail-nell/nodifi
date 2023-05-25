<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class OrgIdAddressesType extends DataTransferObject
{
    public string $UniqueID;

    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\OrgIdAddressType[]|null */
    public ?array $orgIdAddress;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
