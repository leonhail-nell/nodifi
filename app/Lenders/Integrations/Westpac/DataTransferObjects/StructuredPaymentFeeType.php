<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Lenders\Integrations\Westpac\Enum;
use App\Nodifi\Money\Money;

final class StructuredPaymentFeeType extends DataTransferObject
{
    public string $UniqueID;

    public ?Money $totalAmount;

    public ?Enum\YesNo $disclosed;

    public ?string $reference;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
