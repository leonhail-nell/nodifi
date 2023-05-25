<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Lenders\Integrations\Westpac\Enum;
use App\Nodifi\Money\Money;

final class CardHolderType extends DataTransferObject
{
    public string $UniqueID;

    public ?string $reference;

    public ?Enum\YesNo $principal;

    public ?Enum\YesNo $additional;

    public ?Enum\YesNo $feeWaive;

    public ?float $percentAllocated;

    public ?Money $amountAllocated;

    public ?string $dailyLimit;

    public ?BranchType $branch;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
