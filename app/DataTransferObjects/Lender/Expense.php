<?php

declare(strict_types=1);

namespace App\DataTransferObjects\Lender;

use App\DataTransferObjects\Lender;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\Fields\Expense as MacquarieExpense;
use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Fields\Expense as PepperExpense;

/**
 * @see \App\Models\Application\Expense
 */
class Expense extends Lender
{
    public MacquarieExpense $macquarie;

    public PepperExpense $pepper;
}
