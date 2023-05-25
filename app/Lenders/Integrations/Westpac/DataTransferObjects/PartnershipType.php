<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class PartnershipType extends DataTransferObject
{
    public string $UniqueID;

    public ?string $partnershipName;

    public ?CompanyNameType $companyName;

    public ?CompanyNumberType $companyNumber;

    public ?string $orgRegisteredForGST;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
