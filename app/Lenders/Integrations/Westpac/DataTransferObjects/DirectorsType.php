<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class DirectorsType extends DataTransferObject
{
    public string $UniqueID;

    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\DirectorType[]|null */
    public ?array $director;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
