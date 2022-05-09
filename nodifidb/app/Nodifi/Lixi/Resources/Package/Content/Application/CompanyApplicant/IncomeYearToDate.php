<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant;

use App\Nodifi\Lixi\Resources\Income as BaseIncome;

class IncomeYearToDate extends BaseIncome
{
    public float $companyProfitAfterTax;

    public float $companyProfitBeforeTax;
}
