<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Resources\Package\Content\Application\Household\ExpenseDetails;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Household extends FlexibleDataTransferObject
{
    public string $uniqueID;

    public int $sequenceNumber;

    public ExpenseDetails $expenseDetails;
}
