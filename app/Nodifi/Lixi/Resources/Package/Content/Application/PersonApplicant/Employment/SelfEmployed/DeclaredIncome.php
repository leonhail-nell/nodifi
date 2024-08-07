<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed;

use App\Nodifi\Lixi\LixiDataTransferObject;

class DeclaredIncome extends LixiDataTransferObject
{
    /** @var float|int|null */
    public $incomeAmount;

    /** @var float|int|null */
    public $netIncomeAmount;
}
