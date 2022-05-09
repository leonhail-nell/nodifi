<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant;

use App\Nodifi\Lixi\Resources\Income as BaseIncome;

class Income extends BaseIncome
{
    public ?float $incomeAmount;

    public ?float $netIncomeAmount;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\Income\BusinessActivityStatement[]|null */
    public ?array $businessActivityStatement;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\Income\NonRecurringIncome[]|null */
    public ?array $nonRecurringIncome;
}
