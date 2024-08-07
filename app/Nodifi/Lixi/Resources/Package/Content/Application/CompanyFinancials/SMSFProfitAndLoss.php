<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyFinancials;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyFinancials\SMSFProfitAndLoss\Expenses;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyFinancials\SMSFProfitAndLoss\Income;

class SMSFProfitAndLoss extends LixiDataTransferObject
{
    public ?Expenses $expenses;

    public ?Income $income;
}
