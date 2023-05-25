<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class FeesListType extends DataTransferObject
{
    public string $UniqueID;

    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\FeesType[]|null */
    public ?array $fees;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
