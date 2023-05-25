<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class BranchAddressType extends DataTransferObject
{
    public string $UniqueID;

    public ?string $addressLine1;

    public ?string $addressLine2;

    public ?string $suburb;

    public ?int $postcode;

    public ?string $state;

    public ?string $countryCode;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
