<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class DependentListType extends DataTransferObject
{
    public string $UniqueID;

    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\DependentType[]|null */
    public ?array $dependent;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
