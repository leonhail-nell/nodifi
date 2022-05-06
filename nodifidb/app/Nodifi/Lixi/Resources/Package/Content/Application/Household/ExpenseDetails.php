<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Household;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ExpenseDetails extends FlexibleDataTransferObject
{
    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Household\ExpenseDetails\LivingExpense[] */
    public $livingExpense;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Household\ExpenseDetails\OtherCommitment[]|null */
    public $otherCommitment;
}
