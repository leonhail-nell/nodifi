<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use Carbon\CarbonInterface;

final class OrgIdAddressType extends DataTransferObject
{
    public string $UniqueID;

    public ?string $unitNumber;

    public ?string $streetNumber;

    public ?string $streetName;

    public ?string $street;

    public ?string $suburb;

    public ?string $state;

    public ?string $postCode;

    public ?string $countryCode;

    public ?CarbonInterface $startDate;

    public ?string $orgIdAddressReference;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
