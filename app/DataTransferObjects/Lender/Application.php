<?php

declare(strict_types=1);

namespace App\DataTransferObjects\Lender;

use App\DataTransferObjects\Lender;
use App\Lenders\Integrations\MoneyPlace\DataTransferObjects\Fields\Application as MoneyPlaceApplication;

/**
 * @see \App\Models\Application\Application
 */
class Application extends Lender
{
    public MoneyPlaceApplication $moneyPlace;
}
