<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Household;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Household\ExpenseDetails\TotalSystemCalculatedLivingExpenses;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Household\ExpenseDetails\TotalUserStatedLivingExpenses;

class ExpenseDetails extends LixiDataTransferObject
{
    public ?YesNo $brokerVerifiedExpense;

    public ?string $brokerVerifiedExpenseDetails;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Household\ExpenseDetails\LivingExpense[]|null */
    public ?array $livingExpense;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Household\ExpenseDetails\OtherCommitment[]|null */
    public ?array $otherCommitment;

    public ?string $statedLessThanCalculatedLivingExpensesDetails;

    public ?TotalSystemCalculatedLivingExpenses $totalSystemCalculatedLivingExpenses;

    public ?TotalUserStatedLivingExpenses $totalUserStatedLivingExpenses;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'brokerVerifiedExpense' => YesNo::tryFrom(data_get($parameters, 'brokerVerifiedExpense')),
        ]));
    }
}
