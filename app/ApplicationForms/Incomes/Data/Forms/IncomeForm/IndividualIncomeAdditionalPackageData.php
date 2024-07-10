<?php

declare(strict_types=1);

namespace App\ApplicationForms\Incomes\Data\Forms\IncomeForm;

use App\ApplicationForms\Incomes\Requests\SaveIncomeRequest;
use App\Data\Data;
use App\Models\Application\Income;
use App\Nodifi\Money\Money;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class IndividualIncomeAdditionalPackageData extends Data
{
    public function __construct(
        public ?Money $overtimePay,
        public ?Money $bonus,
        public ?Money $commission,
        public ?Money $workAllowance,
    ) {
    }

    public static function fromRequest(SaveIncomeRequest $request): self
    {
        return new static(
            overtimePay: Money::makeWhen($request->input('individualIncomeAdditionalPackage.overtimePay')),
            bonus: Money::makeWhen($request->input('individualIncomeAdditionalPackage.bonus')),
            commission: Money::makeWhen($request->input('individualIncomeAdditionalPackage.commission')),
            workAllowance: Money::makeWhen($request->input('individualIncomeAdditionalPackage.workAllowance')),
        );
    }

    public static function fromIncome(Income $income): self
    {
        return new static(
            overtimePay: Money::makeWhen($income->overtime_pay_monthly_net),
            bonus: Money::makeWhen($income->bonus_monthly_net),
            commission: Money::makeWhen($income->commission_monthly_net),
            workAllowance: Money::makeWhen($income->work_allowance_net_monthly),
        );
    }
}
