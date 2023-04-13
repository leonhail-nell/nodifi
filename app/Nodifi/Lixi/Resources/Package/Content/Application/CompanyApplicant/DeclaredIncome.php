<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant;

use App\Nodifi\Lixi\LixiDataTransferObject;

class DeclaredIncome extends LixiDataTransferObject
{
    /** @var float|int|null */
    public $incomeAmount;

    /** @var float|int|null */
    public $netIncomeAmount;
}
