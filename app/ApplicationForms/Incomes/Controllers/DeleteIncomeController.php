<?php

declare(strict_types=1);

namespace App\ApplicationForms\Incomes\Controllers;

use App\Models\Application\Application;
use App\Models\Application\Income;
use App\Models\Application\Person;

class DeleteIncomeController
{
    public function __invoke(
        Application $application,
        Person $person,
        Income $income,
    ) {
        $income->delete();

        return response()->noContent();
    }
}
