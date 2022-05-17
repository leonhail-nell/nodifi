<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Household;

use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Household\ExpenseDetails\TotalSystemCalculatedLivingExpenses;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Household\ExpenseDetails\TotalUserStatedLivingExpenses;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ExpenseDetails extends FlexibleDataTransferObject
{
    public ?TotalSystemCalculatedLivingExpenses $totalSystemCalculatedLivingExpenses;

    public ?TotalUserStatedLivingExpenses $totalUserStatedLivingExpenses;

    public ?YesNo $brokerVerifiedExpense;

    public ?string $brokerVerifiedExpenseDetails;

    public ?string $statedLessThanCalculatedLivingExpensesDetails;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Household\ExpenseDetails\LivingExpense[]|null */
    public ?array $livingExpense;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Household\ExpenseDetails\OtherCommitment[]|null */
    public ?array $otherCommitment;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'brokerVerifiedExpense' => YesNo::tryFrom(data_get($parameters, 'brokerVerifiedExpense')),
        ]));
    }
}
