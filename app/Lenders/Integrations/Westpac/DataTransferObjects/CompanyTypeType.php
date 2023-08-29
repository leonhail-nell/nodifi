<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Lenders\Integrations\Westpac\Enum;

final class CompanyTypeType extends DataTransferObject
{
    public ?Enum\CompanyType\CompanyTypeName $companyTypeName;

    public ?string $description;
}
