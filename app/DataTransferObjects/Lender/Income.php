<?php

declare(strict_types=1);

namespace App\DataTransferObjects\Lender;

use App\DataTransferObjects\Lender;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Fields\Income as FinanceOneIncome;
use App\Lenders\Integrations\Money3\DataTransferObjects\Fields\Income as Money3Income;
use App\Lenders\Integrations\MoneyPlace\DataTransferObjects\Fields\Income as MoneyPlaceIncome;
use App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\Fields\Income as PepperIncome;
use App\Lenders\Integrations\Plenti\DataTransferObjects\Fields\Income as PlentiIncome;
use App\Lenders\Integrations\Westpac\DataTransferObjects\Fields\Income as WestpacIncome;

/**
 * @see \App\Models\Application\Income
 */
class Income extends Lender
{
    public FinanceOneIncome $financeOne;

    public Money3Income $money3;

    public MoneyPlaceIncome $moneyPlace;

    public PepperIncome $pepper;

    public PlentiIncome $plenti;

    public WestpacIncome $westpac;
}
