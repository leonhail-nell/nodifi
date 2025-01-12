<?php

declare(strict_types=1);

namespace App\ApplicationForms\Expenses\Controllers;

use App\ApplicationForms\Expenses\Data\Responses\LivingExpenseData;
use App\Models\Application\Application;
use App\Models\Application\Person;

class GetLivingExpensesForPersonController
{
    public function __invoke(
        Application $application,
        Person $person,
    ) {
        return LivingExpenseData::fromPerson($person);
    }
}
