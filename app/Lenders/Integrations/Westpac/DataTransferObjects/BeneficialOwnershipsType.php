<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class BeneficialOwnershipsType extends DataTransferObject
{
    public string $UniqueID;

    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\ReferencesType[]|null */
    public ?array $references;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
