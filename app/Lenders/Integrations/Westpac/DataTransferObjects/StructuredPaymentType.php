<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Nodifi\Money\Money;

final class StructuredPaymentType extends DataTransferObject
{
    public string $UniqueID;

    public ?Money $amount;

    public ?YearMonthType $date;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
