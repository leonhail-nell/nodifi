<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class DeclaredIncome extends FlexibleDataTransferObject
{
    /** @var float|int|null */
    public $incomeAmount;

    /** @var float|int|null */
    public $netIncomeAmount;
}
