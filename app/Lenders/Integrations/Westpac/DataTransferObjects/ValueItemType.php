<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Nodifi\Money\Money;

final class ValueItemType extends DataTransferObject
{
    public ?Money $value;

    public ?OwnershipType $ownership;
}
