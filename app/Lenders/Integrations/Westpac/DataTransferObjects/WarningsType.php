<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class WarningsType extends DataTransferObject
{
    public string $UniqueID;

    public ?string $page;

    public ?string $field;

    public ?string $description;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
