<?php

declare(strict_types=1);

namespace App\DataTransferObjects\Lender;

use App\DataTransferObjects\Lender;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\Fields\Expense as MacquarieExpense;

/**
 * @see \App\Models\Application\Expense
 */
class Expense extends Lender
{
    public MacquarieExpense $macquarie;
}
