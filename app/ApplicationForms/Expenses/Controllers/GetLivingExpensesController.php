<?php

declare(strict_types=1);

namespace App\ApplicationForms\Expenses\Controllers;

use App\ApplicationForms\Expenses\Data\Responses\LivingExpenseData;
use App\Models\Application\Application;

class GetLivingExpensesController
{
    public function __invoke(
        Application $application,
    ) {
        return LivingExpenseData::fromApplication($application);
    }
}
