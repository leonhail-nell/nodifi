<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Enums\YesNo;
use App\Lenders\Integrations\Westpac\Enum;

final class ResidencyType extends DataTransferObject
{
    public string $UniqueID;

    public ?string $residencyStatus;

    public ?Enum\Country $country;

    public ?YesNo $permanentInAustralia;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
