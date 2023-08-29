<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Nodifi\Money\Money;
use Carbon\CarbonInterface;

final class DrawDownType extends DataTransferObject
{
    public ?CarbonInterface $drawDownDate;

    public ?Money $drawDownAmount;
}
