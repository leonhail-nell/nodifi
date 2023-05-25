<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use Carbon\CarbonInterface;

final class OrgIdDirectorType extends DataTransferObject
{
    public string $UniqueID;

    public ?string $familyName;

    public ?string $firstGivenName;

    public ?CarbonInterface $birthDate;

    public ?OrgIdAddressType $orgIdAddress;

    public ?string $orgIdDirectorReference;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
