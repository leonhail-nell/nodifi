<?php

declare(strict_types=1);

namespace App\DataTransferObjects\Lender;

use App\DataTransferObjects\Lender;
use App\Lenders\Integrations\MoneyPlace\DataTransferObjects\Fields\Liability as MoneyPlaceLiability;

/**
 * @see \App\Models\Application\Liability
 */
class Liability extends Lender
{
    public MoneyPlaceLiability $moneyPlace;
}
