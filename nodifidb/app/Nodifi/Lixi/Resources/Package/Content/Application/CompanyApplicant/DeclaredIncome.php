<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class DeclaredIncome extends FlexibleDataTransferObject
{
    /** @var float|int|null */
    public $incomeAmount;

    /** @var float|int|null */
    public $netIncomeAmount;
}
