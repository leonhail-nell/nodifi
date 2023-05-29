<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Enums\YesNo;
use App\Lenders\Integrations\Westpac\Enum;
use Carbon\CarbonInterface;

final class DriversLicenceType extends DataTransferObject
{
    public string $UniqueID;

    public ?YesNo $licenceHeld;

    public ?string $driversLicenceNumber;

    public ?Enum\State $state;

    public ?CarbonInterface $expiryDate;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
