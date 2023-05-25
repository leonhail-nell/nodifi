<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class EntityApplicantsType extends DataTransferObject
{
    public string $UniqueID;

    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\EntityApplicantType[]|null */
    public ?array $entityApplicant;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
