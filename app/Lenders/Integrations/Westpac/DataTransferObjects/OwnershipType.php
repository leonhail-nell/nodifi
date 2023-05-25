<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class OwnershipType extends DataTransferObject
{
    public string $UniqueID;

    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\PercentOwnedType[]|null */
    public ?array $percentOwned;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
