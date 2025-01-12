<?php

declare(strict_types=1);

namespace App\ApplicationForms\Incomes\Controllers;

use App\ApplicationForms\Incomes\Data\Forms\IncomeForm\IncomeFormData;
use App\Models\Application\Application;
use App\Models\Application\Income;
use App\Models\Application\Person;

class GetIncomeController
{
    public function __invoke(
        Application $application,
        Person $person,
        Income $income,
    ) {
        return IncomeFormData::fromIncome($income);
    }
}
