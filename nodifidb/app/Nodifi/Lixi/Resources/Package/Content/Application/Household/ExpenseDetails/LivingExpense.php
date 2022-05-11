<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Household\ExpenseDetails;

use App\Nodifi\Lixi\Resources\Expense;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Household\ExpenseDetails\LivingExpense\PercentResponsible;

class LivingExpense extends Expense
{
    public ?PercentResponsible $percentResponsible;
}
