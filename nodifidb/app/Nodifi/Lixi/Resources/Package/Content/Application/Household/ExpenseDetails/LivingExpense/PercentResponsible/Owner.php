<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Household\ExpenseDetails\LivingExpense\PercentResponsible;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Owner extends FlexibleDataTransferObject
{
    public int $sequenceNumber;

    public string $x_Party;

    public float $percent;
}
