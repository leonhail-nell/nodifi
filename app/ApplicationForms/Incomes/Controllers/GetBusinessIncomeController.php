<?php

declare(strict_types=1);

namespace App\ApplicationForms\Incomes\Controllers;

use App\ApplicationForms\Incomes\Data\Responses\BusinessIncomeData;
use App\Models\Application\Application;
use App\Models\Application\Business;
use Illuminate\Http\Response as HttpResponse;

class GetBusinessIncomeController
{
    public function __invoke(
        Application $application,
        Business $business,
    ) {
        $income = $business->businessIncome();

        abort_unless(
            filled($income),
            HttpResponse::HTTP_NOT_FOUND
        );

        return BusinessIncomeData::fromIncome($income);
    }
}
