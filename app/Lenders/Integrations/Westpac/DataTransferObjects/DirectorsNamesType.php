<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class DirectorsNamesType extends DataTransferObject
{
    public string $UniqueID;

    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\PersonNameType[]|null */
    public ?array $personName;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
