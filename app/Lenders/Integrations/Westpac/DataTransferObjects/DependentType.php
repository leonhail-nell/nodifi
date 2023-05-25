<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class DependentType extends DataTransferObject
{
    public string $UniqueID;

    public ?int $age;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
