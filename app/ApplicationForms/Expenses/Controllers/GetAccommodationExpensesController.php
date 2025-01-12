<?php

declare(strict_types=1);

namespace App\ApplicationForms\Expenses\Controllers;

use App\ApplicationForms\Expenses\Data\Responses\ExpenseData;
use App\Models\Application\Application;

class GetAccommodationExpensesController
{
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
