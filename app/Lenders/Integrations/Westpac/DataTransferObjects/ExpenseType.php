<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Lenders\Integrations\Westpac\Enum;
use App\Nodifi\Money\Money;

final class ExpenseType extends DataTransferObject
{
    public string $UniqueID;

    public ?string $description;

    public ?string $expenseType;

    public ?LenderType $lender;

    public ?OwnershipType $ownership;

    public ?Enum\PaymentPeriod\PeriodUnit $periodUnit;

    public ?Money $value;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
