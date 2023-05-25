<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class CompanyNameType extends DataTransferObject
{
    public string $UniqueID;

    public ?string $businessName;

    public ?string $companyFullName;

    public ?string $licenceNumber;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
