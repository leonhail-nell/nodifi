<?php

declare(strict_types=1);

namespace App\ApplicationForms\Expenses\Controllers;

use App\ApplicationForms\Expenses\Data\Responses\ExpenseData;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class GetAccommodationExpensesController
{
    #[Operation('Get Accommodation Expenses')]
    #[Tag(ApiGroup::ApplicationFormsExpenses->value)]
    #[Response(ExpenseData::class, isCollection: true)]
    public function __invoke(
        Application $application,
    ) {
        return ExpenseData::collection($application
            ->expenses
            ->filter->isAccommodationExpense()
            ->values()
        );
    }
}
