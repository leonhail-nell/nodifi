<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class PersonApplicantsType extends DataTransferObject
{
    public string $UniqueID;

    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\PersonApplicantType[]|null */
    public ?array $personApplicant;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
