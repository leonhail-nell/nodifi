<?php

declare(strict_types=1);

namespace App\DataTransferObjects\Lender;

use App\DataTransferObjects\Lender;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Fields\Loan as FinanceOneLoan;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\Fields\Loan as MacquarieLoan;
use App\Lenders\Integrations\Money3\DataTransferObjects\Fields\Loan as Money3Loan;
use App\Lenders\Integrations\MoneyPlace\DataTransferObjects\Fields\Loan as MoneyPlaceLoan;
use App\Lenders\Integrations\NowFinance\DataTransferObjects\Fields\Loan as NowFinanceLoan;
use App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\Fields\Loan as PepperLoan;
use App\Lenders\Integrations\Westpac\DataTransferObjects\Fields\Loan as WestpacLoan;

/**
 * @see \App\Models\Application\Loan
 */
class Loan extends Lender
{
    public FinanceOneLoan $financeOne;

    public MacquarieLoan $macquarie;

    public Money3Loan $money3;

    public MoneyPlaceLoan $moneyPlace;

    public PepperLoan $pepper;

    public WestpacLoan $westpac;

    public NowFinanceLoan $nowFinance;
}
