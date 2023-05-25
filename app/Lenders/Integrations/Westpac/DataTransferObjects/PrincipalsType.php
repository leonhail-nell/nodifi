<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class PrincipalsType extends DataTransferObject
{
    public string $UniqueID;

    /** @var string[]|null */
    public ?array $principal;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
