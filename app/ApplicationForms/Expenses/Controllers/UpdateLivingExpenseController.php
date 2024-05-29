<?php

declare(strict_types=1);

namespace App\ApplicationForms\Expenses\Controllers;

use App\ApplicationForms\Expenses\Actions\UpdateLivingExpenses;
use App\ApplicationForms\Expenses\Data\Responses\LivingExpenseData;
use App\ApplicationForms\Expenses\Requests\UpdateLivingExpenseRequest;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\Models\Application\Expense;
use App\Nodifi\Enum\Kinds;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;
use Illuminate\Validation\ValidationException;

class UpdateLivingExpenseController
{
    #[Operation('Update Living Expense')]
    #[Tag(ApiGroup::Expenses->value)]
    #[Request(UpdateLivingExpenseRequest::class)]
    #[Response(LivingExpenseData::class)]
    public function __invoke(
        UpdateLivingExpenseRequest $request,
        Application $application,
        Expense $expense,
        UpdateLivingExpenses $updateLivingExpenses,
    ) {
        throw_unless(
            is_null($expense->kind_id) || $expense->isLivingExpense(),
            ValidationException::withMessages([
                'expense' => 'Expense must be a living expense.',
            ])
        );

        $expense->update([
            'kind_id' => Kinds\Expense::livingExpenses()->value,
        ]);

        return LivingExpenseData::fromExpense(
            $updateLivingExpenses(
                $expense,
                ...$request->toLivingExpenses()->toArray()
            )
        );
    }
}
