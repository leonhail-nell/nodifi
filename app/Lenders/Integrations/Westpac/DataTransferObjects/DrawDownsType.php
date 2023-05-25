<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class DrawDownsType extends DataTransferObject
{
    public string $UniqueID;

    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\DrawDownType[]|null */
    public ?array $drawDown;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
