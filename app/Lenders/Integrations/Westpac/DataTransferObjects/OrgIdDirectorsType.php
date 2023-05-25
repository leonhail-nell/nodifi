<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class OrgIdDirectorsType extends DataTransferObject
{
    public string $UniqueID;

    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\OrgIdDirectorType[]|null */
    public ?array $orgIdDirector;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
