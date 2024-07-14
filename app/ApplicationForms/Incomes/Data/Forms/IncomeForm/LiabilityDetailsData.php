<?php

declare(strict_types=1);

namespace App\ApplicationForms\Incomes\Data\Forms\IncomeForm;

use App\Data\Data;
use App\Enums\YesNo;
use App\Models\Application\Income;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\FinancialInstitution;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\FinancialObjects\FinancialObject;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class LiabilityDetailsData extends Data
{
    public function __construct(
        public ?string $id,
        public ?Kinds\Liability $kind,
        public ?Money $amountOwing,
        public ?Money $amountFinanced,
        public ?FinancialInstitution $financialInstitution,
        public string $otherInstitution,
        public ?bool $toBePaidOut,
        public ?Money $paymentAmount,
        public ?Frequency $paymentFrequency,
    ) {
    }

    /**
     * @return \Illuminate\Support\Collection<array-key, App\ApplicationForms\Incomes\Data\Forms\IncomeForm\LiabilityDetailsData>
     */
    public static function fromRequest(Request $request): Collection
    {
        return $request->collect('individualIncomeRentalAssetDetails.liabilityDetails')->map(fn ($data) => new static(
            id: data_get($data, 'id'),
            kind: Kinds\Liability::tryFromNull(data_get($data, 'kind')),
            amountOwing: Money::make(data_get($data, 'amountOwing')),
            amountFinanced: Money::make(data_get($data, 'amountFinanced')),
            financialInstitution: FinancialInstitution::whenFilled(data_get($data, 'financialInstitution')),
            otherInstitution: data_get($data, 'otherInstitution') ?: '',
            toBePaidOut: data_get($data, 'toBePaidOut'),
            paymentAmount: Money::make(data_get($data, 'paymentAmount')),
            paymentFrequency: Frequency::tryFromNull(data_get($data, 'paymentFrequency'))
        ));
    }

    /**
     * @return \Illuminate\Support\Collection<array-key, App\ApplicationForms\Incomes\Data\Forms\IncomeForm\LiabilityDetailsData>
     */
    public static function fromIncome(Income $income): Collection
    {
        $financialObject = FinancialObject::from($income);

        $expense = $financialObject->expenses->first();

        return $financialObject->liabilities->map(fn ($liability) => new static(
            id: $liability->id,
            kind: $liability?->liability_kind,
            amountOwing: Money::make($liability?->amount_owing),
            amountFinanced: Money::make($liability?->amount_financed),
            financialInstitution: FinancialInstitution::whenFilled($liability?->financial_institution),
            otherInstitution: $liability?->other_institution ?: '',
            toBePaidOut: YesNo::tryFromNull($liability?->to_be_paid_out)?->toBoolean(),
            paymentAmount: Money::make($expense?->payment_amount),
            paymentFrequency: Frequency::tryFromNull($expense?->payment_frequency),
        ));
    }
}
