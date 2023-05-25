<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Lenders\Integrations\Westpac\Enum;
use App\Nodifi\Money\Money;

final class EligibilityType extends DataTransferObject
{
    public string $UniqueID;

    public ?Enum\YesNo $hasConnectionId;

    public ?string $CISKey;

    public ?string $customerId;

    public ?Money $businessLoanLimit;

    public ?Money $businessOverdraftLimit;

    public ?string $CIGSStatus;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
