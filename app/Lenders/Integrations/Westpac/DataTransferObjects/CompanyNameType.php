<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Models\Application\Business;

final class CompanyNameType extends DataTransferObject
{
    public ?string $businessName;

    public ?string $companyFullName;

    public ?string $licenceNumber;

    public static function fromBusiness(Business $business): self
    {
        return new self([
            'businessName' => $business->business_legal_name,
            'companyFullName' => $business->registered_business_name,
        ]);
    }

    public function toArray(): array
    {
        return array_filter(array_of_strings(parent::toArray()));
    }
}
