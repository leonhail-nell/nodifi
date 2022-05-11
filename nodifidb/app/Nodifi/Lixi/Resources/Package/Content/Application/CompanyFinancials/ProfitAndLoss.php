<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyFinancials;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ProfitAndLoss extends FlexibleDataTransferObject
{
    public float $leaseExpenses;

    public float $nonCashBenefits;

    public float $nonRecurringExpenses;

    public float $nonRecurringIncome;

    public float $operatingExpenses;
}
