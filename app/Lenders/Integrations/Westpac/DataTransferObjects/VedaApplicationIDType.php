<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class VedaApplicationIDType extends DataTransferObject
{
    public string $UniqueID;

    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\GeneratedIdType[]|null */
    public ?array $generatedId;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
