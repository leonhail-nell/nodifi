<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Household;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ExpenseDetails extends FlexibleDataTransferObject
{
    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Household\ExpenseDetails\LivingExpense[]|null */
    public ?array $livingExpense;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Household\ExpenseDetails\OtherCommitment[]|null */
    public ?array $otherCommitment;
}
