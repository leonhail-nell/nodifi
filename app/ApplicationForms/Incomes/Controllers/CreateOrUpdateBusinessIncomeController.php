<?php

declare(strict_types=1);

namespace App\ApplicationForms\Incomes\Controllers;

use App\ApplicationForms\Incomes\Actions\CreateOrUpdateBusinessIncome;
use App\ApplicationForms\Incomes\Data\Responses\BusinessIncomeData;
use App\ApplicationForms\Incomes\Requests\CreateOrUpdateBusinessIncomeRequest;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Nodifi\Enum\Values\IncomeVerificationMethod;
use App\Nodifi\Enum\Values\ReportingPeriod;

class CreateOrUpdateBusinessIncomeController
{
    public function __invoke(
        CreateOrUpdateBusinessIncomeRequest $request,
        Application $application,
        Business $business,
        CreateOrUpdateBusinessIncome $createOrUpdateBusinessIncome,
    ) {
        return BusinessIncomeData::fromIncome($createOrUpdateBusinessIncome(
            business: $business,
            incomeVerificationMethod: IncomeVerificationMethod::tryFrom($request->input('incomeVerificationMethod')),
            reportingPeriod: ReportingPeriod::tryFrom($request->input('reportingPeriod')),
            revenue: $request->input('revenue'),
            depreciation: $request->input('depreciation'),
            profitBeforeTaxAnnual: $request->input('profitBeforeTaxAnnual'),
        ));
    }
}
