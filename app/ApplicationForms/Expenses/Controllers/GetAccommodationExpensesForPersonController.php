<?php

declare(strict_types=1);

namespace App\ApplicationForms\Expenses\Controllers;

use App\ApplicationForms\Expenses\Data\Responses\ExpenseData;
use App\Models\Application\Application;
use App\Models\Application\Person;

class GetAccommodationExpensesForPersonController
{
    public function __invoke(
        Application $application,
        Person $person,
    ) {
        return ExpenseData::collection($person
            ->expenses
            ->filter->isAccommodationExpense()
            ->values()
        );
    }
}
