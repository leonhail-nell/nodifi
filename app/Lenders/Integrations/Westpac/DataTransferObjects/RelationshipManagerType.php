<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class RelationshipManagerType extends DataTransferObject
{
    public string $UniqueID;

    public ?string $managerName;

    public ?FixedPhoneType $phone;

    public ?string $manage;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
