<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class ReferencesType extends DataTransferObject
{
    public string $UniqueID;

    /** @var string[]|null */
    public ?array $reference;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
