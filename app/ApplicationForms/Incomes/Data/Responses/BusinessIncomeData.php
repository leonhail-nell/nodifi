<?php

declare(strict_types=1);

namespace App\ApplicationForms\Incomes\Data\Responses;

use App\Data\Data;
use App\Models\Application\Income;
use App\Nodifi\Enum\Values\IncomeVerificationMethod;
use App\Nodifi\Enum\Values\ReportingPeriod;
use App\Nodifi\Money\Money;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class BusinessIncomeData extends Data
{
    public function __construct(
        public readonly ?IncomeVerificationMethod $incomeVerificationMethod,
        public readonly ?ReportingPeriod $reportingPeriod,
        public readonly ?Money $revenue,
        public readonly ?Money $depreciation,
        public readonly ?Money $profitBeforeTaxAnnual,
    ) {}

    public static function fromIncome(Income $income): BusinessIncomeData
    {
        return new self(
            incomeVerificationMethod: IncomeVerificationMethod::tryFromNull($income->income_verification_method),
            reportingPeriod: ReportingPeriod::tryFromNull($income->reporting_period),
            revenue: Money::makeWhen($income->revenue),
            depreciation: Money::makeWhen($income->depreciation),
            profitBeforeTaxAnnual: Money::makeWhen($income->profit_before_tax_annual)
        );
    }
}
