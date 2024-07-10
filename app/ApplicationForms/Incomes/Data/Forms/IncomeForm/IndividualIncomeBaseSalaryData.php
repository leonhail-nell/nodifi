<?php

declare(strict_types=1);

namespace App\ApplicationForms\Incomes\Data\Forms\IncomeForm;

use App\ApplicationForms\Incomes\Requests\SaveIncomeRequest;
use App\Data\Data;
use App\Models\Application\Income;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Money\Money;
use App\Rules\AcceptedEnum;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class IndividualIncomeBaseSalaryData extends Data
{
    public function __construct(
        public ?Money $netStandardPay,
        public ?Frequency $incomePeriod,
        public ?Money $grossAnnualIncome,
        public ?Money $netMonthlyAmount,
    ) {
    }

    public static function fromRequest(SaveIncomeRequest $request): self
    {
        return new static(
            netStandardPay: Money::makeWhen($request->input('individualIncomeBaseSalary.netStandardPay')),
            incomePeriod: Frequency::tryFromNull($request->input('individualIncomeBaseSalary.incomePeriod')),
            grossAnnualIncome: Money::makeWhen($request->input('individualIncomeBaseSalary.grossAnnualIncome')),
            netMonthlyAmount: Money::makeWhen($request->input('individualIncomeBaseSalary.netMonthlyAmount')),
        );
    }

    public static function fromIncome(Income $income): self
    {
        return new static(
            netStandardPay: Money::makeWhen($income->net_standard_pay),
            incomePeriod: Frequency::tryFromNull($income->income_period),
            grossAnnualIncome: Money::makeWhen($income->gross_annual_income),
            netMonthlyAmount: Money::makeWhen($income->net_monthly_amount),
        );
    }

    public static function rules(): array
    {
        return [
            'netStandardPay' => [
                'present',
                'nullable',
                'numeric',
            ],
            'incomePeriod' => [
                'present',
                'nullable',
                new AcceptedEnum(Frequency::class),
            ],
            'grossAnnualIncome' => [
                'present',
                'nullable',
                'numeric',
            ],
            'netMonthlyAmount' => [
                'present',
                'nullable',
                'numeric',
            ],
        ];
    }
}
