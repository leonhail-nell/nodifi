<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Enums\YesNo;
use App\Nodifi\Money\Money;

final class CardHolderType extends DataTransferObject
{
    public string $UniqueID;

    public ?string $reference;

    public ?YesNo $principal;

    public ?YesNo $additional;

    public ?YesNo $feeWaive;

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
