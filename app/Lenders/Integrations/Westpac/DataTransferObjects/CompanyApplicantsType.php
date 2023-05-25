<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class CompanyApplicantsType extends DataTransferObject
{
    public string $UniqueID;

    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\CompanyApplicantType[]|null */
    public ?array $companyApplicant;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
