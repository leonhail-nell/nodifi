<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class TrustApplicantsType extends DataTransferObject
{
    public string $UniqueID;

    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\TrustApplicantType[]|null */
    public ?array $trustApplicant;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
