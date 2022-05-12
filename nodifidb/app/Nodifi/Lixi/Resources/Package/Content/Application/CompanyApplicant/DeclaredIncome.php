<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant;

use App\Nodifi\Lixi\Resources\Income;

class DeclaredIncome extends Income
{
    public float $incomeAmount;

    public ?float $netIncomeAmount;
}
