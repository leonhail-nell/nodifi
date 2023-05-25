<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Lenders\Integrations\Westpac\Enum;

final class CompanyTypeType extends DataTransferObject
{
    public string $UniqueID;

    public ?Enum\CompanyType\CompanyTypeName $companyTypeName;

    public ?string $description;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
