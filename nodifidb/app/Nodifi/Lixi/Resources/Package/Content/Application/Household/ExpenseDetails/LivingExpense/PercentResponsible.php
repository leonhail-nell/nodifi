<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Household\ExpenseDetails\LivingExpense;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class PercentResponsible extends FlexibleDataTransferObject
{
    public string $proportions;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Household\ExpenseDetails\LivingExpense\PercentResponsible\Owner[] */
    public array $owner;
}
