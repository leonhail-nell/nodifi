<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects\Fields;

use App\DataTransferObjects\Lender\Contracts\BuildsFromAttributes;
use App\Lenders\Integrations\Westpac\Enum\CompanyType\CompanyTypeName;
use App\Lenders\Integrations\Westpac\Enum\Industry;
use App\Lenders\Integrations\Westpac\Enum\TrustApplicant\TrustType;
use Spatie\DataTransferObject\DataTransferObject;

class Business extends DataTransferObject implements BuildsFromAttributes
{
    public ?Industry $industry;

    public ?CompanyTypeName $companyType;

    public ?TrustType $trustType;

    public static function fromAttribute(array $lender, array $parameters): DataTransferObject
    {
        return new static([
            'industry' => Industry::tryFrom($lender['industry'] ?? ''),
            'companyType' => CompanyTypeName::tryFrom($lender['companyType'] ?? ''),
            'trustType' => TrustType::tryFrom($lender['trustType'] ?? ''),
        ]);
    }
}
