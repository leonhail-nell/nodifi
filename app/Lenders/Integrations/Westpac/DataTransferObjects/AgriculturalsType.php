<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class AgriculturalsType extends DataTransferObject
{
    public string $UniqueID;

    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\AgriculturalType[]|null */
    public ?array $agricultural;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
