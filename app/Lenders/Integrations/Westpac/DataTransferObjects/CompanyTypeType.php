<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Lenders\Integrations\Westpac\Enum;
use App\Models\Application\Business;

final class CompanyTypeType extends DataTransferObject
{
    public ?Enum\CompanyType\CompanyTypeName $companyTypeName;

    public ?string $description;

    public static function fromBusiness(Business $business)
    {
        return new self([
            'companyTypeName' => $business->lender->westpac->companyType,
        ]);
    }

    public function toArray(): array
    {
        return array_filter(array_of_strings(parent::toArray()));
    }
}
