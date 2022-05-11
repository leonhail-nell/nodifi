<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyFinancials\ProfitAndLoss;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class CompanyFinancials extends FlexibleDataTransferObject
{
    public string $uniqueID;

    public ProfitAndLoss $profitAndLoss;
}
