<?php

declare(strict_types=1);

namespace App\ApplicationForms\Incomes\Actions;

use App\Models\Application\Business;
use App\Models\Application\Income;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\IncomeVerificationMethod;
use App\Nodifi\Enum\Values\ReportingPeriod;

class CreateOrUpdateBusinessIncome
{
    public function __invoke(
        Business $business,
        ?IncomeVerificationMethod $incomeVerificationMethod,
        ?ReportingPeriod $reportingPeriod,
        ?string $revenue,
        ?string $depreciation,
        ?string $profitBeforeTaxAnnual,
    ): Income {
        if ($income = $business->businessIncome()) {
            $income->update([
                'income_verification_method' => $incomeVerificationMethod,
                'reporting_period' => $reportingPeriod,
                'revenue' => $revenue,
                'depreciation' => $depreciation,
                'profit_before_tax_annual' => $profitBeforeTaxAnnual,
            ]);

            return $income;
        }

        return tap(Income::forceCreate([
            'kind_id' => Kinds\Income::businessIncome(),
            'application_id' => $business->application_id,
            'income_verification_method' => $incomeVerificationMethod,
            'reporting_period' => $reportingPeriod,
            'revenue' => $revenue,
            'depreciation' => $depreciation,
            'profit_before_tax_annual' => $profitBeforeTaxAnnual,
        ]), function (Income $income) use ($business) {
            $business->incomes()->save($income);
        });
    }
}
