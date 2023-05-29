<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Enums\YesNo;
use App\Nodifi\Money\Money;

final class StructuredPaymentFeeType extends DataTransferObject
{
    public string $UniqueID;

    public ?Money $totalAmount;

    public ?YesNo $disclosed;

    public ?string $reference;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
