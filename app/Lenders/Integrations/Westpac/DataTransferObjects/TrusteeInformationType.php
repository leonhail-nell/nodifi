<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class TrusteeInformationType extends DataTransferObject
{
    public string $UniqueID;

    public ?string $trusteeType;

    public ?string $ABNACN;

    public ?PersonNameType $personName;

    public ?CompanyNameType $companyName;

    public ?CompanyNameType $entityName;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
