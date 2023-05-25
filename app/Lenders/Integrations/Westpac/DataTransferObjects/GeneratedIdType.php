<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class GeneratedIdType extends DataTransferObject
{
    public string $UniqueID;

    public ?string $id;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
