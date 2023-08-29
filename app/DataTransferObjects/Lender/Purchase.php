<?php

declare(strict_types=1);

namespace App\DataTransferObjects\Lender;

use App\DataTransferObjects\Lender;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Fields\Purchase as FinanceOnePurchase;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\Fields\Purchase as MacquariePurchase;
use App\Lenders\Integrations\MoneyPlace\DataTransferObjects\Fields\Purchase as MoneyPlacePurchase;
use App\Lenders\Integrations\Westpac\DataTransferObjects\Fields\Purchase as WestpacPurchase;

/**
 * @see \App\Models\Application\Purchase
 */
class Purchase extends Lender
{
    public FinanceOnePurchase $financeOne;

    public MacquariePurchase $macquarie;

    public MoneyPlacePurchase $moneyPlace;

    public WestpacPurchase $westpac;
}
