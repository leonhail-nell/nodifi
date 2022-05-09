<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Resources\Package\Content\Application\Household\ExpenseDetails;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Household extends FlexibleDataTransferObject
{
    public int $sequenceNumber;

    public string $uniqueID;

    public ?int $numberOfAdults;

    public ?int $numberOfDependants;

    public ExpenseDetails $expenseDetails;
}
