<?php

declare(strict_types=1);

namespace App\ApplicationForms\Expenses\Controllers;

use App\ApplicationForms\Data\Models\UpdateExpenseData;
use App\ApplicationForms\Data\Models\UpdateOccupancyData;
use App\ApplicationForms\Expenses\Concerns\FiltersExpenses;
use App\ApplicationForms\Expenses\Data\Responses\ExpenseData;
use App\ApplicationForms\Expenses\Requests\UpdateAccommodationExpenseRequest;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\Models\Application\Expense;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;
use Illuminate\Validation\ValidationException;

class UpdateAccommodationExpenseController
{
    use FiltersExpenses;

    #[Operation('Update Accommodation Expense')]
    #[Tag(ApiGroup::ApplicationFormsExpenses->value)]
    #[Request(UpdateAccommodationExpenseRequest::class)]
    #[Response(ExpenseData::class)]
    public function __invoke(
        UpdateAccommodationExpenseRequest $request,
        Application $application,
        Expense $expense,
    ) {
        throw_unless(
            is_null($expense->kind_id) || $this->isAccommodationExpense($expense),
            ValidationException::withMessages([
                'expense' => 'Cannot update expense of this kind.',
            ])
        );

        $expense->update(
            UpdateExpenseData::fromUpdateAccommodationExpenseRequest($request)->toArray()
        );

        if ($request->has('people')) {
            $expense->people()->sync(
                $request->input('people')
            );
        }

        $occupancy = $expense->address?->occupancies?->first(fn ($occupancy) => $expense
            ->people
            ->pluck('id')
            ->contains($occupancy->person_id)
        );

        $occupancy?->update(
            UpdateOccupancyData::fromUpdateAccommodationExpenseRequest($request)->toArray()
        );

        return ExpenseData::fromExpense($expense->refresh());
    }
}
