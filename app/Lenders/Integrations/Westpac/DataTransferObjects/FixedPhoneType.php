<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Lenders\Integrations\Westpac\Enum;

final class FixedPhoneType extends DataTransferObject
{
    public string $UniqueID;

    public ?string $countryCode;

    public ?string $areaCode;

    public ?string $phoneNumber;

    public ?Enum\YesNo $preferredContactMethod;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
