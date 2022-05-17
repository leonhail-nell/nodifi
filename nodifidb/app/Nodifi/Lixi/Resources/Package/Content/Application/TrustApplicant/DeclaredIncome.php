<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\TrustApplicant;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class DeclaredIncome extends FlexibleDataTransferObject
{
    public ?float $incomeAmount;

    public ?float $netIncomeAmount;
}
