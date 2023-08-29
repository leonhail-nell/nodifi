<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Enums\YesNo;
use App\Nodifi\Money\Money;

final class StructuredPaymentFeeType extends DataTransferObject
{
    public ?Money $totalAmount;

    public ?YesNo $disclosed;

    public ?string $reference;
}
