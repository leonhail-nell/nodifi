<?php

declare(strict_types=1);

namespace App\DataTransferObjects\Lender;

use App\DataTransferObjects\Lender;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Fields\Occupancy as FinanceOneOccupancy;

/**
 * @see \App\Models\Application\Occupancy
 */
class Occupancy extends Lender
{
    public FinanceOneOccupancy $financeOne;
}
