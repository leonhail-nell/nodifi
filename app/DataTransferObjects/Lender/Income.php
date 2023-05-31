<?php

declare(strict_types=1);

namespace App\DataTransferObjects\Lender;

use App\DataTransferObjects\Lender;
use App\Lenders\Integrations\MoneyPlace\DataTransferObjects\Fields\Income as MoneyPlaceIncome;

/**
 * @see \App\Models\Application\Income
 */
class Income extends Lender
{
    public MoneyPlaceIncome $moneyPlace;
}
