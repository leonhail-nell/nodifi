<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class EmploymentsType extends DataTransferObject
{
    public string $UniqueID;

    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\EmploymentType[]|null */
    public ?array $employment;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
