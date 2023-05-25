<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class DurationType extends DataTransferObject
{
    public string $UniqueID;

    public ?int $length;

    public ?string $units;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
