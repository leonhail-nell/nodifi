<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class PercentOwnedType extends DataTransferObject
{
    public string $UniqueID;

    public ?string $reference;

    public ?float $percent;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
