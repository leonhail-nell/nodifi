<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class IntegerType extends DataTransferObject
{
    public string $UniqueID;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
